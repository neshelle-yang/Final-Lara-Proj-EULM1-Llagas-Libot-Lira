@csrf
<div class="grid gap-4 sm:grid-cols-2">
    @foreach ([
        'title' => ['Title', 'text', 'Title of the book', false],
        'author' => ['Author', 'text', 'Name of the author', false],
        'isbn' => ['ISBN', 'text', ' e.g. 978-0-262-04630-5', false],
        'publisher' => ['Publisher', 'text', 'Name of the publisher', true],
        'publication_year' => ['Publication year', 'number', 'e.g. 2022', true],
        'shelf_location' => ['Shelf location', 'text', 'Shelf code, e.g. B-6', true],
        'quantity' => ['Total copies', 'number', 'e.g. 4', false],
        'available_copies' => ['Available copies', 'number', 'e.g. 4', false],
    ] as $field => [$label, $type, $hint, $optional])
        <div>
            <x-input-label :for="$field">
                {{ $label }}
                @if ($optional)
                    <span class="ml-1 text-xs font-normal text-gray-400">*optional</span>
                @endif
            </x-input-label>
            <x-text-input :id="$field" :name="$field" :type="$type" class="mt-1 block w-full" :value="old($field, $book->$field)" :placeholder="$hint" />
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
