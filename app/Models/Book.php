<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'isbn',
        'author_id',
        'category_id',
        'description',
        'publisher',
        'published_date',
        'pages',
        'language',
        'total_copies',
        'available_copies',
        'location',
        'status',
        'cover_image',
    ];

    protected $casts = [
        'published_date' => 'date',
    ];

    public function author()
    {
        return $this->belongsTo(Author::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    public function currentBorrowings()
    {
        return $this->borrowings()->where('status', 'borrowed');
    }

    public function isAvailable()
    {
        return $this->available_copies > 0 && $this->status === 'available';
    }

    public function getAvailabilityStatusAttribute()
    {
        if ($this->available_copies === 0) {
            return 'All copies borrowed';
        }
        return "{$this->available_copies} of {$this->total_copies} available";
    }
}
