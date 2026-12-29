<span @class([
    'inline-block rounded px-2 py-0.5 text-xs font-medium',
    'bg-emerald-100 text-emerald-800' => $borrowing->borrowing_status === 'Returned',
    'bg-amber-100 text-amber-800' => $borrowing->borrowing_status === 'Borrowed',
    'bg-red-100 text-red-800' => $borrowing->borrowing_status === 'Overdue',
])>{{ $borrowing->borrowing_status }}</span>
