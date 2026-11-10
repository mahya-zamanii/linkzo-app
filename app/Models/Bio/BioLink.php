<?php

namespace App\Models\Bio;

use App\Traits\UserOwnershipTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BioLink extends Model
{
    use HasFactory;
    use UserOwnershipTrait;

    protected $fillable = [
        'profile_id',
        'title',
        'url',
        'short_code',
        'icon',
        'sort_order',
        'is_active',
        'user_id',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */

    /**
     * تشخیص خودکار آیکون بر اساس URL
     */
    public static function detectIcon(string $url): string
    {
        $url = trim(strtolower($url));
        if (!preg_match('#^https?://#', $url)) {
            $url = 'https://' . $url;
        }

        $host = parse_url($url, PHP_URL_HOST) ?? $url;

        $patterns = [
            'telegram'  => ['t.me', 'telegram.me', 'telegram.org'],
            'instagram' => ['instagram.com'],
            'whatsapp'  => ['wa.me', 'whatsapp.com'],
            'eitaa'     => ['eitaa.com'],
            'rubika'    => ['rubika.ir'],
            'x'         => ['x.com', 'twitter.com'],
            'facebook'  => ['facebook.com'],
            'youtube'   => ['youtube.com'],
            'linkedin'  => ['linkedin.com'],
            'github'    => ['github.com'],
            'aparat'    => ['aparat.com'],
            'bale'      => ['bale.ai'],
            'soroush'   => ['soroush-app.ir'],
            'igap'      => ['igap.net'],
        ];

        foreach ($patterns as $key => $domains) {
            foreach ($domains as $domain) {
                if (str_contains($host, $domain)) {
                    return $key . '.png';
                }
            }
        }

        return 'default.png';
    }

    public function profile()
    {
        return $this->belongsTo(BioProfile::class, 'profile_id');
    }

    public function clicks()
    {
        return $this->hasMany(BioLinkClick::class, 'link_id');
    }
}
