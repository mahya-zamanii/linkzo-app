<?php

namespace App\Models\Bio;

use App\Traits\UserOwnershipTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BioSetting extends Model
{
    use HasFactory;
    use UserOwnershipTrait;

    protected $fillable = [
        'profile_id',
        'template',
        'background_color',
        'background_image',
        'font_family',
        'custom_font_path',
        'text_color',
        'button_color',
        'button_text_color',
        'button_radius',
        'allow_index',
        'meta_title',
        'meta_description',
        'og_title',
        'og_description',
        'og_image',
        'page_password',
        'content_blocks',
        'user_id',
    ];

    protected $casts = [
        'allow_index'   => 'boolean',
        'content_blocks' => 'array',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */

    protected static function booted()
    {
        static::creating(function ($setting) {
            if (empty($setting->content_blocks)) {
                $setting->content_blocks = [
                    ['id' => 'avatar',       'type' => 'avatar',       'sort_order' => 1, 'visible' => true],
                    ['id' => 'title',        'type' => 'title',        'sort_order' => 2, 'visible' => true],
                    ['id' => 'phone',        'type' => 'phone',        'sort_order' => 3, 'visible' => true],
                    ['id' => 'description',  'type' => 'description',  'sort_order' => 4, 'visible' => true],
                    ['id' => 'social_links', 'type' => 'social_links', 'sort_order' => 5, 'visible' => true],
                ];
            }
        });
    }

    public function profile()
    {
        return $this->belongsTo(BioProfile::class, 'profile_id');
    }
}
