<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Borrowing extends Model
{
    public const FINE_PER_DAY = 5;

    protected $primaryKey = 'borrowing_id';

    protected $fillable = [
        'book_id', 'member_id', 'borrow_date', 'due_date',
        'return_date', 'borrowing_status', 'fine', 'remarks',
    ];

    protected function casts(): array
    {
        return ['borrow_date' => 'date', 'due_date' => 'date', 'return_date' => 'date', 'fine' => 'decimal:2'];
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class, 'book_id', 'book_id');
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'member_id', 'member_id');
    }

    public static function statusFor(string $due, ?string $returned): string
    {
        if ($returned) {
            return 'Returned';
        }

        return Carbon::parse($due)->lt(today()) ? 'Overdue' : 'Borrowed';
    }

    // Days late (up to the return date, or today if not yet returned) x daily fine
    public static function fineFor(string $due, ?string $returned): float
    {
        $due = Carbon::parse($due)->startOfDay();
        $end = $returned ? Carbon::parse($returned)->startOfDay() : today();

        return $end->gt($due) ? $due->diffInDays($end) * self::FINE_PER_DAY : 0;
    }

    // Keep unreturned records up to date as days pass
    public static function refreshOverdue(): void
    {
        static::whereNull('return_date')->whereDate('due_date', '<', today())->get()
            ->each(fn (self $b) => $b->update([
                'borrowing_status' => 'Overdue',
                'fine' => self::fineFor($b->due_date->toDateString(), null),
            ]));
    }
}
