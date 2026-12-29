<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    public const STATUSES = ['Available', 'Unavailable', 'Archived'];

    protected $primaryKey = 'book_id';

    protected $fillable = [
        'book_category_id', 'title', 'author', 'isbn', 'publisher', 'publication_year',
        'quantity', 'available_copies', 'shelf_location', 'book_status',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'book_category_id', 'category_id');
    }

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class, 'book_id', 'book_id');
    }

    // Add or remove copies on the shelf and keep the status in step
    public function adjustCopies(int $change): void
    {
        $this->available_copies = max(0, min($this->quantity, $this->available_copies + $change));

        if ($this->book_status !== 'Archived') {
            $this->book_status = $this->available_copies > 0 ? 'Available' : 'Unavailable';
        }

        $this->save();
    }
}
