<?php

namespace Azuriom\Plugin\PscLink\Models;

use Azuriom\Models\Traits\HasTablePrefix;
use Azuriom\Models\User;
use Azuriom\Plugin\Shop\Models\Payment as ShopPayment;
use Illuminate\Database\Eloquent\Model;

class PscLinkPayment extends Model
{
    use HasTablePrefix;

    protected string $prefix = 'psclink_';

    protected $table = 'psclink_payments';

    protected $fillable = [
        'user_id',
        'shop_payment_id',
        'psc_code',
        'card_amount',
        'required_amount',
        'currency',
        'status',
        'admin_note',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'card_amount'   => 'float',
        'required_amount' => 'float',
        'reviewed_at'   => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function shopPayment()
    {
        return $this->belongsTo(ShopPayment::class, 'shop_payment_id');
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isDenied(): bool
    {
        return $this->status === 'denied';
    }

    public function statusColor(): string
    {
        return match ($this->status) {
            'pending'  => 'warning',
            'approved' => 'success',
            'denied'   => 'danger',
            default    => 'secondary',
        };
    }

    public function maskedCode(): string
    {
        $clean = preg_replace('/\D/', '', $this->psc_code);
        if (strlen($clean) !== 16) {
            return $this->psc_code;
        }

        return substr($clean, 0, 4).'-'.str_repeat('*', 4).'-'.str_repeat('*', 4).'-'.substr($clean, 12, 4);
    }

    public static function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public static function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public static function scopeDenied($query)
    {
        return $query->where('status', 'denied');
    }
}
