<?php

namespace App\Models;

use App\Traits\UserOwnershipTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdvancedLink extends Model
{
    use SoftDeletes;
    use UserOwnershipTrait;

    protected $fillable = [
        'user_id',
        'original_url',
        'short_code',
        'description',
        'is_protected',
        'password_hash',
        'max_attempts',
        'failed_attempts',
        'lock_until',
        'is_active',
        'expire_at',
        'expire_mode',
        'expire_days',
        'expire_hours',
        'expire_minutes',
        'visits_count',
        'last_accessed_at',
    ];

    protected $casts = [
        'is_protected' => 'boolean',
        'is_active'    => 'boolean',
        'lock_until'   => 'datetime',
        'expire_at'    => 'datetime',
        'last_accessed_at' => 'datetime',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function visits() {
        return $this->hasMany(AdvancedLinkVisit::class);
    }

    // منقضی؟
    public function isExpired(): bool {
        return $this->expire_at !== null && now()->greaterThan($this->expire_at);
    }

    // قفل موقت؟
    public function isLocked(): bool {
        return $this->lock_until !== null && now()->lessThan($this->lock_until);
    }

    // محاسبه expire_at از duration (اگر داده شده)
    public function computeExpireAtFromDuration(): void {
        if ($this->expire_mode !== 'duration') return;
        $d = (int)($this->expire_days ?? 0);
        $h = (int)($this->expire_hours ?? 0);
        $m = (int)($this->expire_minutes ?? 0);
        if ($d + $h + $m > 0) {
            $this->expire_at = now()->copy()->addDays($d)->addHours($h)->addMinutes($m);
        }
    }
}
