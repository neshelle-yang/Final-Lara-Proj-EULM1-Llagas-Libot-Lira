@csrf
<div class="grid gap-4 sm:grid-cols-2">
    @foreach ([
        'title' => ['Title', 'text'],
        'author' => ['Author', 'text'],
        'isbn' => ['ISBN', 'text'],
        'publisher' => ['Publisher', 'text'],
        'publication_year' => ['Publication year', 'number'],
        'shelf_location' => ['Shelf location', 'text'],
        'quantity' => ['Total copies', 'number'],
        'available_copies' => ['Available copies', 'number'],
    ] as $field => [$label, $type])
        <div>
            <x-input-label :for="$field" :value="$label" />
            <x-text-input :id="$field" :name="$field" :type="$type" class="mt-1 block w-full" :value="old($field, $book->$field)" />
            <x-input-error :messages="$errors->get($field)" class="mt-1" />
        </div>
    @endforeach

    <div>
        <x-input-label for="book_category_id" value="Category" />
        <select id="book_category_id" name="book_category_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            <option value="">Choose a category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->category_id }}" @selected(old('book_category_id', $book->book_category_id) == $category->category_id)>{{ $category->category_name }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('book_category_id')" class="mt-1" />
    </div>

    <div>
        <x-input-label for="book_status" value="Status" />
        <select id="book_status" name="book_status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            @foreach (\App\Models\Book::STATUSES as $status)
                <option @selected(old('book_status', $book->book_status) === $status)>{{ $status }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('book_status')" class="mt-1" />
    </div>
</div>

<div class="mt-6 flex items-center gap-4">
    <x-primary-button>Save book</x-primary-button>
    <a href="{{ route('books.index') }}" class="text-sm text-gray-600 underline">Cancel</a>
</div>
