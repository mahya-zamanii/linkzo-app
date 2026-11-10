<?php

namespace App\Models;

use App\Traits\UserOwnershipTrait;
use Illuminate\Database\Eloquent\Model;

class BulkQrItem extends Model
{
    use UserOwnershipTrait;

    protected $fillable = [
        'bulk_qr_id','title','url','qr_path','status','error_message',  'user_id',
    ];

    public function bulk()
    {
        return $this->belongsTo(BulkQr::class, 'bulk_qr_id');
    }
}
