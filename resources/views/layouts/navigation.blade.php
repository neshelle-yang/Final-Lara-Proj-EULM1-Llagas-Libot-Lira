<nav x-data="{ open: false }" class="bg-slate-800 border-b border-slate-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center space-x-6">
                <a href="{{ route('dashboard') }}" class="font-semibold tracking-tight text-white">
                    Library Management System
                </a>

                <div class="hidden sm:flex sm:space-x-2">
                    <a href="{{ route('dashboard') }}"
                       class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-slate-900 text-white' : 'text-slate-200 hover:bg-slate-700 hover:text-white' }}">
                        Dashboard
                    </a>

                    @if (Route::has('books.index'))
                        <a href="{{ route('books.index') }}"
                           class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('books.*') ? 'bg-slate-900 text-white' : 'text-slate-200 hover:bg-slate-700 hover:text-white' }}">
                            Books
                        </a>
                    @endif

                    @if (Route::has('categories.index'))
                        <a href="{{ route('categories.index') }}"
                           class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('categories.*') ? 'bg-slate-900 text-white' : 'text-slate-200 hover:bg-slate-700 hover:text-white' }}">
                            Categories
                        </a>
                    @endif

                    @if (Route::has('members.index'))
                        <a href="{{ route('members.index') }}"
                           class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('members.*') ? 'bg-slate-900 text-white' : 'text-slate-200 hover:bg-slate-700 hover:text-white' }}">
                            Members
                        </a>
                    @endif

                    @if (Route::has('borrowings.index'))
                        <a href="{{ route('borrowings.index') }}"
                           class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('borrowings.*') ? 'bg-slate-900 text-white' : 'text-slate-200 hover:bg-slate-700 hover:text-white' }}">
                            Borrowings
                        </a>
                    @endif
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:space-x-3">
                <span class="px-2.5 py-1 text-xs font-semibold rounded bg-slate-700 text-slate-100">
                    {{ Auth::user()->role ?? 'Staff' }}
                </span>

                <a href="{{ route('profile.edit') }}" class="text-sm text-slate-200 hover:text-white">
                    {{ Auth::user()->name }}
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 text-sm rounded-md bg-slate-700 hover:bg-slate-600 text-white">
                        Log Out
                    </button>
                </form>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="p-2 rounded-md text-slate-200 hover:bg-slate-700 hover:text-white">
                    <span class="text-sm font-medium">Menu</span>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-slate-900 px-4 py-3 space-y-2">
        <a href="{{ route('dashboard') }}" class="block py-1.5 text-sm text-slate-100">Dashboard</a>
        @if (Route::has('books.index'))
            <a href="{{ route('books.index') }}" class="block py-1.5 text-sm text-slate-100">Books</a>
        @endif
        @if (Route::has('categories.index'))
            <a href="{{ route('categories.index') }}" class="block py-1.5 text-sm text-slate-100">Categories</a>
        @endif
        @if (Route::has('members.index'))
            <a href="{{ route('members.index') }}" class="block py-1.5 text-sm text-slate-100">Members</a>
        @endif
        @if (Route::has('borrowings.index'))
            <a href="{{ route('borrowings.index') }}" class="block py-1.5 text-sm text-slate-100">Borrowings</a>
        @endif
        <a href="{{ route('profile.edit') }}" class="block py-1.5 text-sm text-slate-300">Profile ({{ Auth::user()->role ?? 'Staff' }})</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm text-slate-300 hover:text-white">Log Out</button>
        </form>
    </div>
</nav>
