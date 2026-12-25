@if (session('success'))
    <div class="rounded-md bg-emerald-50 p-4 text-emerald-800" role="status">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="rounded-md bg-red-50 p-4 text-red-800" role="alert">{{ session('error') }}</div>
@endif
