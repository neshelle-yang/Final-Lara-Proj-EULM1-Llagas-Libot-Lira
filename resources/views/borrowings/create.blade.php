<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Add borrowing</h2>
    </x-slot>

    <div class="max-w-3xl mx-auto py-8 px-4">
        <form method="POST" action="{{ route('borrowings.store') }}" class="bg-white shadow-sm rounded-lg p-6">
            @include('borrowings.form')
        </form>
    </div>
</x-app-layout>
