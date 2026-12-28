<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalBooks = Book::count();
        $totalCopies = (int) Book::sum('quantity');
        $availableCopies = (int) Book::sum('available_copies');
        $totalCategories = Category::count();
        $totalUsers = User::count();

        $totalMembers = Schema::hasTable('members')
            ? DB::table('members')->count()
            : 0;

        $activeBorrowings = Schema::hasTable('borrowings')
            ? DB::table('borrowings')
                ->where('borrowing_status', 'Borrowed')
                ->count()
            : 0;

        $booksByCategory = Category::withCount('books')
            ->orderBy('category_name')
            ->get();

        $chartLabels = $booksByCategory->pluck('category_name')->values();
        $chartCounts = $booksByCategory->pluck('books_count')->values();

        return view('dashboard', compact(
            'totalBooks',
            'totalCopies',
            'availableCopies',
            'totalCategories',
            'totalUsers',
            'totalMembers',
            'activeBorrowings',
            'chartLabels',
            'chartCounts'
        ));
    }
}
