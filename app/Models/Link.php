<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\UserOwnershipTrait;

class Link extends Model
{
    use HasFactory;
    use UserOwnershipTrait;

    protected $fillable = [
        'original_url',
        'short_code',
        'description',
        'visits',
        'user_id',
    ];

    // ارتباط با جدول visits
    public function visits()
    {
        return $this->hasMany(Visit::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
