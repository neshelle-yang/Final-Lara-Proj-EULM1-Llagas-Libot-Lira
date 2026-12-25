<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
}
