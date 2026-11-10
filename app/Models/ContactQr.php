<?php

namespace App\Models;

use App\Traits\UserOwnershipTrait;
use Illuminate\Database\Eloquent\Model;

class ContactQr extends Model
{
    use UserOwnershipTrait;

    protected $fillable = [
        'title', 'first_name', 'last_name', 'phone', 'website', 'user_id',
    ];

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
