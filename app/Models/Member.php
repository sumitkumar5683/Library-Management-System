<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'name',
        'email',
        'phone',
        'address',
        'membership_type',
        'membership_start',
        'membership_end',
        'photo',
        'status',
    ];

    protected $casts = [
        'membership_start' => 'date',
        'membership_end' => 'date',
    ];

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    public function activeBorrowings()
    {
        return $this->hasMany(Borrowing::class)->where('status', 'borrowed');
    }

    public function isActive()
    {
        return $this->status === 'active' && $this->membership_end >= now();
    }

    public function canBorrow()
    {
        $maxBooks = match ($this->membership_type) {
            'premium' => 10,
            'student' => 3,
            default => 5,
        };

        return $this->isActive() && $this->activeBorrowings()->count() < $maxBooks;
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active')
            ->where('membership_end', '>=', now());
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('member_id', 'like', "%{$search}%");
        });
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($member) {
            if (empty($member->member_id)) {
                $member->member_id = 'LIB-' . str_pad(static::max('id') + 1, 6, '0', STR_PAD_LEFT);
            }
        });
    }
}
