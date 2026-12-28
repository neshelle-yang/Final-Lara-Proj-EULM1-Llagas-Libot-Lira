<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">Dashboard</h2>
            <span class="text-sm text-gray-500">
                Welcome, {{ Auth::user()->name }} ({{ Auth::user()->role ?? 'Staff' }})
            </span>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8 space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-5 border-l-4 border-l-slate-800">
                <div class="text-sm text-gray-500">Total Book Titles</div>
                <div class="mt-1 text-2xl font-bold text-gray-900">{{ $totalBooks }}</div>
                <div class="mt-1 text-xs text-gray-500">{{ $availableCopies }} of {{ $totalCopies }} copies available</div>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-5 border-l-4 border-l-slate-800">
                <div class="text-sm text-gray-500">Categories</div>
                <div class="mt-1 text-2xl font-bold text-gray-900">{{ $totalCategories }}</div>
                <div class="mt-1 text-xs text-gray-500">Book classifications</div>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-5 border-l-4 border-l-slate-800">
                <div class="text-sm text-gray-500">Members</div>
                <div class="mt-1 text-2xl font-bold text-gray-900">{{ $totalMembers }}</div>
                <div class="mt-1 text-xs text-gray-500">{{ $activeBorrowings }} active borrowings</div>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-5 border-l-4 border-l-slate-800">
                <div class="text-sm text-gray-500">System Users</div>
                <div class="mt-1 text-2xl font-bold text-gray-900">{{ $totalUsers }}</div>
                <div class="mt-1 text-xs text-gray-500">Admin &amp; Staff accounts</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
            <h3 class="text-base font-semibold text-gray-800 mb-4">Books per Category</h3>
            <div class="h-72">
                <canvas id="booksByCategoryChart"></canvas>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('booksByCategoryChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: @json($chartLabels),
                    datasets: [{
                        label: 'Books',
                        data: @json($chartCounts),
                        backgroundColor: '#1e293b',
                        borderRadius: 6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0 }
                        }
                    },
                    plugins: {
                        legend: { display: false }
                    }
                }
            });
        }
    </script>
</x-app-layout>
