<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">Books</h2>
            <a href="{{ route('books.create') }}" class="rounded-md bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Add book</a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8 space-y-4">
        @include('books.flash')
        <form id="search-form" method="GET" action="{{ route('books.index') }}" class="flex gap-2">
            <x-text-input type="search" name="search" :value="request('search')" class="w-full sm:w-96"
                placeholder="Search title, author, or ISBN" aria-label="Search books" />
            <x-secondary-button type="submit">Search</x-secondary-button>
        </form>

        <div id="results">
            <div class="bg-white shadow-sm rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-800 text-left text-white">
                        <tr>
                            <th class="px-4 py-3">Shelf</th>
                            <th class="px-4 py-3">Title and author</th>
                            <th class="px-4 py-3">Category</th>
                            <th class="px-4 py-3">Copies left</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($books as $book)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3">
                                    <span class="border-l-4 border-slate-800 pl-2 font-semibold">{{ $book->shelf_location ?? 'None' }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-gray-900">{{ $book->title }}</div>
                                    <div class="text-gray-500">{{ $book->author }}</div>
                                </td>
                                <td class="px-4 py-3">{{ $book->category->category_name }}</td>
                                <td class="px-4 py-3">{{ $book->available_copies }} of {{ $book->quantity }}</td>
                                <td class="px-4 py-3">@include('books.status')</td>
                                <td class="px-4 py-3 text-right space-x-3 whitespace-nowrap">
                                    <a href="{{ route('books.show', $book) }}" class="text-slate-700 underline">View</a>
                                    <a href="{{ route('books.edit', $book) }}" class="text-slate-700 underline">Edit</a>
                                    @if (auth()->user()->role === 'Admin')
                                        <button type="button" class="text-red-700 underline" x-data
                                            x-on:click="$dispatch('open-modal', 'delete-book-{{ $book->book_id }}')">Delete</button>

                                        <x-modal name="delete-book-{{ $book->book_id }}" maxWidth="md">
                                            <form method="POST" action="{{ route('books.destroy', $book) }}" class="p-6 text-left whitespace-normal">
                                                @csrf
                                                @method('DELETE')
                                                <p class="text-base">Delete <strong>{{ $book->title }}</strong>? This cannot be undone.</p>
                                                <div class="mt-6 flex justify-end gap-3">
                                                    <x-secondary-button x-on:click="$dispatch('close')">Cancel</x-secondary-button>
                                                    <x-danger-button>Delete book</x-danger-button>
                                                </div>
                                            </form>
                                        </x-modal>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">No books found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $books->links() }}</div>
        </div>
    </div>
</x-app-layout>
