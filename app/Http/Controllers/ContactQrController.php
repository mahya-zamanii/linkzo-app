<?php

namespace App\Http\Controllers;

use App\Models\ContactQr;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ContactQrController extends Controller
{
    public function index()
    {
        $query = ContactQr::with('user')->latest();

        if (!auth()->user()->isSuperAdmin()) {
            $query->where('user_id', auth()->id());
        }
        $items = $query->paginate(12);
        return view('qrcode_contacts.index', compact('items'));
    }

    public function create()
    {
        return view('qrcode_contacts.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'      => 'required|string|max:150',
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'phone'      => 'required|string|max:50',
            'website'    => 'nullable|url|max:200',
        ]);

        $data['phone'] = preg_replace('/\s+/', '', $data['phone']);
        if (!empty($data['website']) && !preg_match('~^https?://~i', $data['website'])) {
            $data['website'] = 'https://' . $data['website'];
        }

        $item = ContactQr::create($data);

        // ثبت لاگ برای ایجاد مخاطب
        ActivityLog::record('created', $item, $item->id);

        return redirect()
            ->route('contact-qrs.show', $item->id)
            ->with('success', 'QR مخاطب با موفقیت ساخته شد.');
    }

    public function show(ContactQr $contact_qr)
    {
        $vcard = $this->buildVCard($contact_qr);

        $qrSvg = QrCode::format('svg')
            ->size(300)
            ->margin(1)
            ->encoding('UTF-8')
            ->generate($vcard);

        return view('qrcode_contacts.show', [
            'item'  => $contact_qr,
            'qrSvg' => $qrSvg,
        ]);
    }

    /** دانلود فایل SVG */
    public function download(ContactQr $contact_qr)
    {
        $vcard = $this->buildVCard($contact_qr);

        $svg = QrCode::format('svg')
            ->size(300)
            ->margin(1)
            ->encoding('UTF-8')
            ->generate($vcard);

        // ثبت لاگ برای دانلود QR
        ActivityLog::record('downloaded', $contact_qr, $contact_qr->id);

        $filename = 'contact_' . $contact_qr->id . '.svg';

        return response($svg, 200)
            ->header('Content-Type', 'image/svg+xml; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="'.$filename.'"')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate');
    }

    /** نمایش تصویر در تب جدید (inline) */
    public function image(ContactQr $contact_qr)
    {
        $vcard = $this->buildVCard($contact_qr);

        $svg = QrCode::format('svg')
            ->size(300)
            ->margin(1)
            ->encoding('UTF-8')
            ->generate($vcard);

        // ثبت لاگ برای نمایش QR
        ActivityLog::record('generated', $contact_qr, $contact_qr->id);

        $filename = 'contact_' . $contact_qr->id . '.svg';

        return response($svg, 200)
            ->header('Content-Type', 'image/svg+xml; charset=UTF-8')
            ->header('Content-Disposition', 'inline; filename="'.$filename.'"')
            ->header('Cache-Control', 'public, max-age=31536000');
    }

    public function vcf(ContactQr $contact_qr)
    {
        $vcard = $this->buildVCard($contact_qr);

        // ثبت لاگ برای دانلود vCard
        ActivityLog::record('downloaded', $contact_qr, $contact_qr->id);

        return response($vcard, 200)
            ->header('Content-Type', 'text/vcard; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="contact_'.$contact_qr->id.'.vcf"')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate');
    }

    /** Helper: ساخت vCard 3.0 (UTF-8) */
    private function buildVCard(ContactQr $c): string
    {
        // escape کاراکترهای خاص vCard
        $esc = fn($s) => str_replace(
            ["\\", "\n", ",", ";"],
            ["\\\\", "\\n", "\,", "\;"],
            (string)($s ?? '')
        );

        $first = $esc($c->first_name);
        $last  = $esc($c->last_name);
        $fn    = $esc(trim($c->first_name . ' ' . $c->last_name));
        $tel   = $esc($c->phone);
        $url   = $esc($c->website);

        $lines = [
            'BEGIN:VCARD',
            'VERSION:3.0',
            "N:{$last};{$first};;;",
            "FN:{$fn}",
            "TEL;TYPE=CELL:{$tel}",
        ];
        if ($url) {
            $lines[] = "URL:{$url}";
        }
        $lines[] = 'END:VCARD';

        return implode("\r\n", $lines) . "\r\n";
    }
}
