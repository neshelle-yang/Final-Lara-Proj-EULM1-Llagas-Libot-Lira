<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Borrowing details</h2>
    </x-slot>

    <div class="max-w-3xl mx-auto py-8 px-4 space-y-4">
        <dl class="bg-white shadow-sm rounded-lg p-6 grid gap-4 sm:grid-cols-2">
            @foreach ([
                'Book' => $borrowing->book->title,
                'Member' => $borrowing->member->fullname.' ('.$borrowing->member->student_no.')',
                'Borrow date' => $borrowing->borrow_date->format('M d, Y'),
                'Due date' => $borrowing->due_date->format('M d, Y'),
                'Return date' => $borrowing->return_date?->format('M d, Y') ?? 'Not yet returned',
                'Fine' => '₱'.$borrowing->fine,
                'Remarks' => $borrowing->remarks ?? 'None',
            ] as $label => $value)
                <div>
                    <dt class="text-sm text-gray-500">{{ $label }}</dt>
                    <dd class="font-medium">{{ $value }}</dd>
                </div>
            @endforeach
            <div>
                <dt class="text-sm text-gray-500">Status</dt>
                <dd>@include('borrowings.status')</dd>
            </div>
        </dl>
        <a href="{{ route('borrowings.index') }}" class="text-sm text-gray-600 underline">Back to borrowings</a>
    </div>
</x-app-layout>
