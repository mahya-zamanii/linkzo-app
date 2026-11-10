<?php

namespace App\Models;

use App\Traits\UserOwnershipTrait;
use Illuminate\Database\Eloquent\Model;

class BulkQr extends Model
{
    use UserOwnershipTrait;

    protected $fillable = [
        'title','file_path','total','processed','status','error_message', 'user_id',
    ];

    public function items()
    {
        return $this->hasMany(BulkQrItem::class);
    }

    public function getProgressPercentAttribute(): int
    {
        if ($this->total <= 0) return 0;
        return (int) round(($this->processed / $this->total) * 100);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
