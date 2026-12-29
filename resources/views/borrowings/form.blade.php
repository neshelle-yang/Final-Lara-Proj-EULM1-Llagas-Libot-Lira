@csrf
<div id="borrowing-form" data-fine-per-day="{{ \App\Models\Borrowing::FINE_PER_DAY }}" class="grid gap-4 sm:grid-cols-2">
    <div>
        <x-input-label for="book_id" value="Book" />
        <select id="book_id" name="book_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            <option value="">Select a book</option>
            @foreach ($books as $book)
                <option value="{{ $book->book_id }}" @selected(old('book_id', $borrowing->book_id) == $book->book_id)>
                    {{ $book->title }} ({{ $book->available_copies }} left)
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('book_id')" class="mt-1" />
    </div>
    <div>
        <x-input-label for="member_id" value="Member" />
        <select id="member_id" name="member_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            <option value="">Select a member</option>
            @foreach ($members as $member)
                <option value="{{ $member->member_id }}" @selected(old('member_id', $borrowing->member_id) == $member->member_id)>
                    {{ $member->fullname }} ({{ $member->student_no }})
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('member_id')" class="mt-1" />
    </div>
    @foreach (['borrow_date' => 'Borrow date', 'due_date' => 'Due date', 'return_date' => 'Return date (leave blank if not returned)'] as $field => $label)
        <div>
            <x-input-label :for="$field" :value="$label" />
            <x-text-input type="date" :id="$field" :name="$field" class="mt-1 block w-full"
                :value="old($field, $borrowing->$field?->toDateString() ?? match ($field) {
                    'borrow_date' => today()->toDateString(),
                    'due_date' => today()->addDays(7)->toDateString(),
                    default => null,
                })" />
            <x-input-error :messages="$errors->get($field)" class="mt-1" />
        </div>
    @endforeach
    <div>
        <p class="text-sm font-medium text-gray-700">Estimated fine</p>
        <p id="fine-preview" class="mt-2 text-lg font-semibold" aria-live="polite">₱0.00</p>
    </div>
    <div class="sm:col-span-2">
        <x-input-label for="remarks" value="Remarks (optional)" />
        <textarea id="remarks" name="remarks" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('remarks', $borrowing->remarks) }}</textarea>
        <x-input-error :messages="$errors->get('remarks')" class="mt-1" />
    </div>
</div>
<div class="mt-6 flex justify-end gap-3">
    <a href="{{ route('borrowings.index') }}" class="px-4 py-2 text-sm text-gray-600 underline">Cancel</a>
    <x-primary-button>Save borrowing</x-primary-button>
</div>
