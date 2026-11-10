<?php

namespace App\Models\Bio;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BioVisit extends Model
{
    use HasFactory;

    protected $fillable = [
        'profile_id',
        'ip_address',
        'country',
        'device',
        'browser',
    ];

    public function profile()
    {
        return $this->belongsTo(BioProfile::class, 'profile_id');
    }
}
