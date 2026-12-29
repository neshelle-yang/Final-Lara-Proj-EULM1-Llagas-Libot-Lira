<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BorrowingController extends Controller
{
    public function index()
    {
        Borrowing::refreshOverdue();

        $borrowings = Borrowing::with(['book', 'member'])
            ->orderByDesc('borrow_date')
            ->orderByDesc('borrowing_id')
            ->paginate(10);

        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        return view('borrowings.create', $this->formData(new Borrowing));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($data) {
            if (! $data['return_date']) {
                $this->takeCopy($data['book_id']);
            }

            Borrowing::create($data);
        });

        return redirect()->route('borrowings.index')->with('success', 'Borrowing recorded.');
    }

    public function show(Borrowing $borrowing)
    {
        Borrowing::refreshOverdue();

        return view('borrowings.show', ['borrowing' => $borrowing->fresh(['book', 'member'])]);
    }

    public function edit(Borrowing $borrowing)
    {
        return view('borrowings.edit', $this->formData($borrowing));
    }

    public function update(Request $request, Borrowing $borrowing)
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($data, $borrowing) {
            // Put the old copy back, then take one for the new details
            if (! $borrowing->return_date) {
                $borrowing->book()->lockForUpdate()->first()->adjustCopies(1);
            }

            if (! $data['return_date']) {
                $sameBook = (int) $data['book_id'] === (int) $borrowing->book_id;
                $this->takeCopy($data['book_id'], $sameBook);
            }

            $borrowing->update($data);
        });

        return redirect()->route('borrowings.index')->with('success', 'Borrowing updated.');
    }

    public function destroy(Borrowing $borrowing)
    {
        DB::transaction(function () use ($borrowing) {
            if (! $borrowing->return_date) {
                $borrowing->book()->lockForUpdate()->first()->adjustCopies(1);
            }

            $borrowing->delete();
        });

        return redirect()->route('borrowings.index')->with('success', 'Borrowing deleted.');
    }

    private function takeCopy(int|string $bookId, bool $alreadyHeld = false): void
    {
        $book = Book::lockForUpdate()->findOrFail($bookId);

        if ($book->available_copies < 1 || (! $alreadyHeld && $book->book_status === 'Archived')) {
            throw ValidationException::withMessages(['book_id' => 'This book has no copy available to borrow.']);
        }

        $book->adjustCopies(-1);
    }

    private function formData(Borrowing $borrowing): array
    {
        return [
            'borrowing' => $borrowing,
            'books' => Book::where(fn ($q) => $q->where('available_copies', '>', 0)->where('book_status', '!=', 'Archived'))
                ->orWhere('book_id', $borrowing->book_id)
                ->orderBy('title')->get(),
            'members' => Member::where('status', 'Active')
                ->orWhere('member_id', $borrowing->member_id)
                ->orderBy('fullname')->get(),
        ];
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'book_id' => ['required', 'exists:books,book_id'],
            'member_id' => ['required', 'exists:members,member_id'],
            'borrow_date' => ['required', 'date', 'before_or_equal:today'],
            'due_date' => ['required', 'date', 'after_or_equal:borrow_date'],
            'return_date' => ['nullable', 'date', 'after_or_equal:borrow_date', 'before_or_equal:today'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);

        // Status and fine are computed here, not typed by the user
        $data['return_date'] ??= null;
        $data['borrowing_status'] = Borrowing::statusFor($data['due_date'], $data['return_date']);
        $data['fine'] = Borrowing::fineFor($data['due_date'], $data['return_date']);

        return $data;
    }
}
