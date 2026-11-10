<?php

namespace App\Models\Bio;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BioLinkClick extends Model
{
    use HasFactory;

    protected $fillable = [
        'link_id',
        'ip_address',
        'country',
        'device',
        'browser',
    ];

    public function link()
    {
        return $this->belongsTo(BioLink::class, 'link_id');
    }
}
