<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use Illuminate\Database\Seeder;

class BorrowingSeeder extends Seeder
{
    public function run(): void
    {
        if (Borrowing::exists()) {
            return;
        }

        $books = Book::where('available_copies', '>', 0)->orderBy('book_id')->get();
        $members = Member::orderBy('member_id')->get();

        for ($i = 0; $i < 10; $i++) {
            $book = $books[$i % $books->count()];
            $borrowed = today()->subDays(20 - $i * 2);
            $due = $borrowed->copy()->addDays(7)->toDateString();
            // First four are returned, the rest are still out
            $returned = $i < 4 ? $borrowed->copy()->addDays(6 + $i)->toDateString() : null;

            Borrowing::create([
                'book_id' => $book->book_id,
                'member_id' => $members[$i % $members->count()]->member_id,
                'borrow_date' => $borrowed->toDateString(),
                'due_date' => $due,
                'return_date' => $returned,
                'borrowing_status' => Borrowing::statusFor($due, $returned),
                'fine' => Borrowing::fineFor($due, $returned),
            ]);

            if (! $returned) {
                $book->adjustCopies(-1);
            }
        }
    }
}
