<?php

namespace App\Models\Bio;

use App\Traits\UserOwnershipTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BioProfile extends Model
{
    use HasFactory;
    use UserOwnershipTrait;

    protected $fillable = [
        'user_id',
        'slug',
        'custom_slug',
        'title',
        'phone',
        'description',
        'avatar',
        'status',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function links()
    {
        return $this->hasMany(BioLink::class, 'profile_id');
    }

    public function settings()
    {
        return $this->hasOne(BioSetting::class, 'profile_id');
    }

    public function visits()
    {
        return $this->hasMany(BioVisit::class, 'profile_id');
    }
}
