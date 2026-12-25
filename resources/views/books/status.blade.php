<span @class([
    'inline-block rounded px-2 py-0.5 text-xs font-medium',
    'bg-emerald-100 text-emerald-800' => $book->book_status === 'Available',
    'bg-amber-100 text-amber-800' => $book->book_status === 'Unavailable',
    'bg-gray-200 text-gray-700' => $book->book_status === 'Archived',
])>{{ $book->book_status }}</span>
