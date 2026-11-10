<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QRCodeController extends Controller
{
    public function index()
    {
        return view('qrcode.index');
    }

    public function generate(Request $request)
    {
        $url = trim($request->input('url', ''));
        if ($url !== '' && !preg_match('~^https?://~i', $url)) {
            $url = 'https://' . $url;
        }
        $request->merge(['url' => $url]);

        $request->validate([
            'url' => 'required|url'
        ]);

        $qrSvg = QrCode::format('svg')
            ->size(250)
            ->margin(1)
            ->generate($url);

        // ثبت لاگ برای تولید QR بدون model_id (یا با مقدار null)
        ActivityLog::record('generated', 'QRCode', null);

        return view('qrcode.index', [
            'url'   => $url,
            'qrSvg' => $qrSvg,
        ]);
    }

    public function image(Request $request)
    {
        $request->validate([
            'url' => 'required|url'
        ]);

        $url = $request->query('url');

        $svg = QrCode::format('svg')->size(250)->margin(1)->generate($url);

        // ثبت لاگ برای نمایش QR بدون model_id (یا با مقدار null)
        ActivityLog::record('show', 'QRCode', null);

        return response($svg, 200)
            ->header('Content-Type', 'image/svg+xml; charset=UTF-8')
            ->header('Content-Disposition', 'inline; filename="qrcode.svg"')
            ->header('Cache-Control', 'public, max-age=31536000');
    }

    public function download(Request $request)
    {
        $request->validate([
            'url' => 'required|url'
        ]);

        $url = $request->query('url');

        $svg = QrCode::format('svg')->size(250)->margin(1)->generate($url);

        // ثبت لاگ برای دانلود QR بدون model_id (یا با مقدار null)
        ActivityLog::record('downloaded', 'QRCode', null);

        return response($svg, 200)
            ->header('Content-Type', 'image/svg+xml; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="qrcode.svg"')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate');
    }
}
