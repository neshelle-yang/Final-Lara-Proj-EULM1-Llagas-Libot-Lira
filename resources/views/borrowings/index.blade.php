<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">Borrowings</h2>
            <a href="{{ route('borrowings.create') }}" class="rounded-md bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Add borrowing</a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8 space-y-4">
        <div class="bg-white shadow-sm rounded-lg overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-800 text-left text-white">
                    <tr>
                        <th class="px-4 py-3">Book</th>
                        <th class="px-4 py-3">Member</th>
                        <th class="px-4 py-3">Borrowed</th>
                        <th class="px-4 py-3">Due</th>
                        <th class="px-4 py-3">Fine</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($borrowings as $borrowing)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-medium">{{ $borrowing->book->title }}</td>
                            <td class="px-4 py-3">{{ $borrowing->member->fullname }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $borrowing->borrow_date->format('M d, Y') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $borrowing->due_date->format('M d, Y') }}</td>
                            <td class="px-4 py-3">₱{{ $borrowing->fine }}</td>
                            <td class="px-4 py-3">@include('borrowings.status')</td>
                            <td class="px-4 py-3 text-right space-x-3 whitespace-nowrap">
                                <a href="{{ route('borrowings.show', $borrowing) }}" class="text-slate-700 underline">View</a>
                                <a href="{{ route('borrowings.edit', $borrowing) }}" class="text-slate-700 underline">Edit</a>
                                @if (auth()->user()->role === 'Admin')
                                    <button type="button" class="text-red-700 underline" x-data
                                        x-on:click="$dispatch('open-modal', 'delete-borrowing-{{ $borrowing->borrowing_id }}')">Delete</button>

                                    <x-modal name="delete-borrowing-{{ $borrowing->borrowing_id }}" maxWidth="md">
                                        <form method="POST" action="{{ route('borrowings.destroy', $borrowing) }}" class="p-6 text-left whitespace-normal">
                                            @csrf
                                            @method('DELETE')
                                            <p class="text-base">Delete the record of <strong>{{ $borrowing->book->title }}</strong> borrowed by {{ $borrowing->member->fullname }}? This cannot be undone.</p>
                                            <div class="mt-6 flex justify-end gap-3">
                                                <x-secondary-button x-on:click="$dispatch('close')">Cancel</x-secondary-button>
                                                <x-danger-button>Delete record</x-danger-button>
                                            </div>
                                        </form>
                                    </x-modal>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">No borrowings yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $borrowings->links() }}
    </div>
</x-app-layout>
