<?php

namespace App\Http\Controllers;

use App\Imports\BulkQrLinksImport;
use App\Models\BulkQr;
use App\Models\BulkQrItem;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Str;
use ZipArchive;

class BulkQrController extends Controller
{
    /** لیست دسته‌ها */
    public function index()
    {
        $batches = BulkQr::with('user')->latest()->paginate(12);
        return view('bulk_qrs.index', compact('batches'));
    }

    /** فرم آپلود */
    public function create()
    {
        return view('bulk_qrs.create');
    }

    /** ذخیره و پردازش */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:150',
            'file'  => 'required|file|mimetypes:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-excel,text/csv,text/plain,application/csv,application/octet-stream|max:10240',
        ], [
            'file.mimetypes' => 'فایل باید از نوع xlsx، xls، csv یا txt باشد.',
            'file.max'       => 'حجم فایل نباید بیشتر از 10 مگابایت باشد.',
        ]);

        // ذخیره فایل اکسل/CSV
        $path = $request->file('file')->store('bulk_qrs/uploads', 'public');

        // ایجاد دسته
        $batch = BulkQr::create([
            'title'      => $data['title'],
            'file_path'  => $path,
            'status'     => 'processing',
            'total'      => 0,
            'processed'  => 0,
        ]);

        // ثبت لاگ برای ایجاد دسته
        ActivityLog::record('created', $batch, $batch->id);

        try {
            // خواندن فایل
            $import = new BulkQrLinksImport();
            Excel::import($import, $request->file('file'));

            $rows = $import->rows; // Collection of assoc rows (heading row)
            // اعتبارسنجی و ایجاد آیتم‌ها
            $items = [];
            foreach ($rows as $r) {
                $title = trim((string)($r['title'] ?? ''));
                $url   = trim((string)($r['url'] ?? ''));

                if ($title === '' || $url === '') {
                    $items[] = [
                        'bulk_qr_id'    => $batch->id,
                        'title'         => $title ?: '(بدون عنوان)',
                        'url'           => $url,
                        'status'        => 'failed',
                        'error_message' => 'عنوان یا لینک خالی است.',
                        'created_at'    => now(), 'updated_at' => now(),
                        'user_id' => auth()->id(),
                    ];
                    continue;
                }

                // نرمال‌سازی URL (اگر scheme ندارد)
                if (!preg_match('~^https?://~i', $url)) {
                    $url = 'https://' . $url;
                }
                if (!filter_var($url, FILTER_VALIDATE_URL)) {
                    $items[] = [
                        'bulk_qr_id'    => $batch->id,
                        'title'         => $title,
                        'url'           => $url,
                        'status'        => 'failed',
                        'error_message' => 'لینک معتبر نیست.',
                        'created_at'    => now(), 'updated_at' => now(),
                        'user_id' => auth()->id(),
                    ];
                    continue;
                }

                $items[] = [
                    'bulk_qr_id'    => $batch->id,
                    'title'         => $title,
                    'url'           => $url,
                    'status'        => 'pending',
                    'created_at'    => now(), 'updated_at' => now(),
                    'user_id' => auth()->id(),
                ];
            }

            // درج یکجا
            if (!empty($items)) {
                BulkQrItem::insert($items);
            }

            // شمارنده‌ها
            $batch->total     = BulkQrItem::where('bulk_qr_id', $batch->id)->count();
            $batch->processed = BulkQrItem::where('bulk_qr_id', $batch->id)->whereIn('status',['success','failed'])->count();
            $batch->save();

            // تولید QR برای pending ها
            $pending = BulkQrItem::where('bulk_qr_id', $batch->id)->where('status','pending')->get();

            foreach ($pending as $item) {
                $this->generateQrForItem($batch, $item);

                // به‌روزرسانی شمارنده
                $batch->processed = BulkQrItem::where('bulk_qr_id',$batch->id)->whereIn('status',['success','failed'])->count();
                $batch->save();
            }

            $batch->status = 'done';
            $batch->save();

            return redirect()->route('bulk-qrs.show', $batch->id)
                ->with('success', 'فایل پردازش شد و QRها ساخته شدند.');
        } catch (\Throwable $e) {
            $batch->status = 'failed';
            $batch->error_message = $e->getMessage();
            $batch->save();

            return redirect()->route('bulk-qrs.index')
                ->with('error', 'خطا در پردازش فایل: ' . $e->getMessage());
        }
    }

    /** نمایش جزئیات دسته و آیتم‌ها */
    public function show(BulkQr $bulk_qr)
    {
        $items = $bulk_qr->items()->latest()->paginate(20);
        return view('bulk_qrs.show', compact('bulk_qr','items'));
    }

    /** دانلود ZIP همه QRهای موفق */


    public function downloadZip(BulkQr $bulk_qr)
    {
        $okItems = $bulk_qr->items()->where('status','success')->get();
        if ($okItems->isEmpty()) {
            return back()->with('error', 'QR موفقی برای دانلود وجود ندارد.');
        }

        $zipName = "bulk_{$bulk_qr->id}.zip";
        $zipPath = storage_path("app/public/bulk_qrs/{$bulk_qr->id}/$zipName");

        @mkdir(dirname($zipPath), 0775, true);

        $zip = new \ZipArchive(); // ← توجه کن به backslash
        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            return back()->with('error', 'امکان ساختن ZIP وجود ندارد.');
        }

        foreach ($okItems as $it) {
            if ($it->qr_path && Storage::disk('public')->exists($it->qr_path)) {
                $abs = Storage::disk('public')->path($it->qr_path);
                $zip->addFile($abs, "{$it->id}_" . \Illuminate\Support\Str::slug($it->title ?? 'qr','_') . ".svg");
            }
        }

        $zip->close();

        return response()->download($zipPath)->deleteFileAfterSend(false);
    }

//    public function downloadZip(BulkQr $bulk_qr)
//    {
//        $okItems = $bulk_qr->items()->where('status','success')->get();
//        if ($okItems->isEmpty()) {
//            return back()->with('error', 'QR موفقی برای دانلود وجود ندارد.');
//        }
//
//        $zipName = "bulk_{$bulk_qr->id}.zip";
//        $zipPath = storage_path("app/public/bulk_qrs/{$bulk_qr->id}/$zipName");
//
//        @mkdir(dirname($zipPath), 0775, true);
//
//        $zip = new ZipArchive();
//        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
//            return back()->with('error', 'امکان ساختن ZIP وجود ندارد.');
//        }
//
//        foreach ($okItems as $it) {
//            if ($it->qr_path && Storage::disk('public')->exists($it->qr_path)) {
//                $abs = Storage::disk('public')->path($it->qr_path);
//                $zip->addFile($abs, "{$it->id}_" . Str::slug($it->title ?? 'qr','_') . ".svg");
//            }
//        }
//
//        $zip->close();
//
//        return response()->download($zipPath)->deleteFileAfterSend(false);
//    }

    /** دانلود تکی SVG آیتم */
    public function downloadItem(BulkQrItem $item)
    {
        if (!$item->qr_path || !Storage::disk('public')->exists($item->qr_path)) {
            return back()->with('error', 'فایل یافت نشد.');
        }
        return response()->download(Storage::disk('public')->path($item->qr_path));
    }

    /** تلاش دوباره برای آیتم‌های ناموفق/درصف (اختیاری اما مفید) */
    public function retryFailed(BulkQr $bulk_qr)
    {
        $items = $bulk_qr->items()->whereIn('status', ['failed','pending'])->get();

        if ($items->isEmpty()) {
            return back()->with('success', 'آیتم ناموفقی برای تلاش دوباره وجود ندارد.');
        }

        $bulk_qr->status = 'processing';
        $bulk_qr->save();

        // ثبت لاگ برای به‌روزرسانی دسته
        ActivityLog::record('updated', $bulk_qr, $bulk_qr->id);

        foreach ($items as $it) {
            $this->generateQrForItem($bulk_qr, $it);
        }

        $bulk_qr->processed = $bulk_qr->items()->whereIn('status',['success','failed'])->count();
        $bulk_qr->total     = $bulk_qr->items()->count();
        $bulk_qr->status    = 'done';
        $bulk_qr->save();

        // ثبت لاگ برای تکمیل به‌روزرسانی
        ActivityLog::record('updated', $bulk_qr, $bulk_qr->id);

        return back()->with('success', 'تلاش دوباره انجام شد.');
    }

    /** Helper: تولید QR برای یک آیتم و ذخیره در استوریج */
    private function generateQrForItem(BulkQr $batch, BulkQrItem $item): void
    {
        try {
            $svg = QrCode::format('svg')
                ->size(512)
                ->margin(1)
                ->encoding('UTF-8')
                ->generate($item->url);

            $dir = "bulk_qrs/{$batch->id}/items";
            $filename = "{$item->id}.svg";
            Storage::disk('public')->put("$dir/$filename", $svg);

            $item->qr_path = "$dir/$filename";
            $item->status  = 'success';
            $item->error_message = null;
            $item->save();

            // ثبت لاگ برای به‌روزرسانی آیتم
            ActivityLog::record('updated', $item, $item->id);
        } catch (\Throwable $e) {
            $item->status = 'failed';
            $item->error_message = $e->getMessage();
            $item->save();

            // ثبت لاگ برای به‌روزرسانی ناموفق آیتم
            ActivityLog::record('updated', $item, $item->id);
        }
    }
}
