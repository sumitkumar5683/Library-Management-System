<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class FeePayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'member_id',
        'fee_type_id',
        'amount',
        'discount',
        'paid_amount',
        'balance',
        'due_date',
        'paid_date',
        'status',
        'payment_method',
        'transaction_id',
        'remarks',
        'collected_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'discount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'balance' => 'decimal:2',
        'due_date' => 'date',
        'paid_date' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($payment) {
            if (empty($payment->invoice_number)) {
                $payment->invoice_number = self::generateInvoiceNumber();
            }
            $payment->calculateBalance();
        });

        static::updating(function ($payment) {
            $payment->calculateBalance();
        });
    }

    public static function generateInvoiceNumber()
    {
        $year = date('Y');
        $month = date('m');
        $lastInvoice = self::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->latest()
            ->first();

        $sequence = $lastInvoice ? (int) substr($lastInvoice->invoice_number, -4) + 1 : 1;

        return "INV-{$year}{$month}-" . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    public function calculateBalance()
    {
        $netAmount = $this->amount - $this->discount;
        $this->balance = max(0, $netAmount - $this->paid_amount);

        if ($this->balance == 0 && $this->paid_amount >= $netAmount) {
            $this->status = 'paid';
            $this->paid_date = $this->paid_date ?? now();
        } elseif ($this->paid_amount > 0 && $this->balance > 0) {
            $this->status = 'partial';
        } elseif ($this->due_date < now() && $this->status !== 'paid') {
            $this->status = 'overdue';
        }
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function feeType()
    {
        return $this->belongsTo(FeeType::class);
    }

    public function collector()
    {
        return $this->belongsTo(User::class, 'collected_by');
    }

    public function scopePending($query)
    {
        return $query->whereIn('status', ['pending', 'partial']);
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', 'overdue')
            ->orWhere(function ($q) {
                $q->whereIn('status', ['pending', 'partial'])
                    ->where('due_date', '<', now());
            });
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    public function getNetAmountAttribute()
    {
        return $this->amount - $this->discount;
    }

    public function isOverdue()
    {
        return $this->status !== 'paid' && $this->due_date < now();
    }

    public function daysOverdue()
    {
        if (!$this->isOverdue()) {
            return 0;
        }
        return Carbon::parse($this->due_date)->diffInDays(now());
    }

    public function getStatusBadgeAttribute()
    {
        return match ($this->status) {
            'paid' => 'success',
            'partial' => 'warning',
            'overdue' => 'danger',
            default => 'info',
        };
    }
}
