<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Edit borrowing</h2>
    </x-slot>

    <div class="max-w-3xl mx-auto py-8 px-4">
        <form method="POST" action="{{ route('borrowings.update', $borrowing) }}" class="bg-white shadow-sm rounded-lg p-6">
            @method('PUT')
            @include('borrowings.form')
        </form>
    </div>
</x-app-layout>
