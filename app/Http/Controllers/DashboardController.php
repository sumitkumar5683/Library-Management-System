<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Member;
use App\Models\Borrowing;
use App\Models\Category;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_books' => Book::count(),
            'total_members' => Member::count(),
            'active_borrowings' => Borrowing::borrowed()->count(),
            'overdue_books' => Borrowing::overdue()->count(),
            'total_categories' => Category::count(),
            'available_books' => Book::sum('available_copies'),
        ];

        $recentBorrowings = Borrowing::with(['book', 'member'])
            ->latest()
            ->take(5)
            ->get();

        $overdueBorrowings = Borrowing::with(['book', 'member'])
            ->overdue()
            ->take(5)
            ->get();

        $popularBooks = Book::withCount('borrowings')
            ->orderByDesc('borrowings_count')
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'recentBorrowings', 'overdueBorrowings', 'popularBooks'));
    }
}
