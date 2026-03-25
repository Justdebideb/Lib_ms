<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    /** @use HasFactory<\Database\Factories\MemberFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phone',
        'address',
        'member_id',
        'membership_date',
        'status',
    ];

    protected $casts = [
        'membership_date' => 'date',
    ];

    /**
     * Get the user associated with the member.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all borrowings for the member.
     */
    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    /**
     * Get current active borrowings.
     */
    public function currentBorrowings()
    {
        return $this->borrowings()->where('status', 'borrowed');
    }

    /**
     * Get overdue borrowings.
     */
    public function overdueBorrowings()
    {
        return $this->borrowings()->where('status', 'borrowed')
            ->where('due_date', '<', now());
    }

    /**
     * Check if member can borrow more books (limit: 5 books at a time).
     */
    public function canBorrowMore()
    {
        return $this->currentBorrowings()->count() < 5;
    }

    /**
     * Get total unpaid fines.
     */
    public function getTotalUnpaidFinesAttribute()
    {
        return $this->borrowings()->where('fine_paid', false)->sum('fine_amount');
    }
}
