<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">{{ $book->title }}</h2>
    </x-slot>

    <div class="max-w-3xl mx-auto py-8 px-4 space-y-4">
        <dl class="bg-white shadow-sm rounded-lg p-6 grid gap-4 sm:grid-cols-2">
            @foreach ([
                'Author' => $book->author,
                'Category' => $book->category->category_name,
                'ISBN' => $book->isbn,
                'Publisher' => $book->publisher,
                'Publication year' => $book->publication_year,
                'Shelf location' => $book->shelf_location,
                'Copies available' => $book->available_copies.' of '.$book->quantity,
            ] as $label => $value)
                <div>
                    <dt class="text-sm text-gray-500">{{ $label }}</dt>
                    <dd class="font-medium">{{ $value ?? 'Not set' }}</dd>
                </div>
            @endforeach
            <div>
                <dt class="text-sm text-gray-500">Status</dt>
                <dd>@include('books.status')</dd>
            </div>
        </dl>
        <a href="{{ route('books.index') }}" class="text-sm text-gray-600 underline">Back to books</a>
    </div>
</x-app-layout>
