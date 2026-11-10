<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdvancedLinkVisit extends Model
{
    protected $fillable = [
        'advanced_link_id',
        'ip',
        'country',
        'user_agent',
        'referrer',
        'is_success',
    ];

    public function link() {
        return $this->belongsTo(AdvancedLink::class, 'advanced_link_id');
    }
}
