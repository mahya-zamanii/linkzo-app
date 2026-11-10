<?php

namespace App\Http\Controllers;

use App\Models\Link;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class LinkController extends Controller
{
    public function index()
    {
        $query = Link::latest();

        if (!auth()->user()->isSuperAdmin()) {
            $query->where('user_id', auth()->id());
        }

        $links = Link::with('user')->latest()->get();

        return view('links.index', compact('links'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'original_url' => 'required|url',
            'description' => 'nullable|string|max:255',
        ]);

        $shortCode = Str::random(6);

        $link = Link::create([
            'original_url' => $request->original_url,
            'short_code'   => $shortCode,
            'description'  => $request->description,
        ]);

        // ثبت لاگ برای ایجاد لینک
        ActivityLog::record('created', 'کدکوتاه '.$link->short_code, $link->id);

        // اطمینان از تولید لینک با پیشوند /l/
        $shortUrl = url("/l/{$shortCode}");

        return redirect()->route('links.index')->with('success', "لینک کوتاه شد! $shortUrl");
    }

    public function show($code)
    {
        $link = Link::where('short_code', $code)->firstOrFail();



        // ثبت آمار
        $link->increment('visits');
        $link->visits()->create([
            'ip' => request()->ip(),
        ]);

        // ثبت لاگ برای به‌روزرسانی آمار بازدید
        ActivityLog::record('show', 'کدکوتاه '.$link->short_code, $link->id);

        return redirect($link->original_url);
    }

    public function qr($id)
    {
        $link = Link::findOrFail($id);

        // ثبت لاگ برای تولید QR
        ActivityLog::record('qr_generated', $link->short_code, $link->id);

        return response()->streamDownload(function() use ($link) {
            echo QrCode::size(200)->generate(url('/l/' . $link->short_code));
        }, 'qrcode.svg');
    }
}
