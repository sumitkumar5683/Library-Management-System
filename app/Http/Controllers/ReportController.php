<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Member;
use App\Models\Borrowing;
use App\Models\Category;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function borrowingReport(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));

        $borrowings = Borrowing::with(['book', 'member'])
            ->whereBetween('issue_date', [$startDate, $endDate])
            ->get();

        $stats = [
            'total_issued' => $borrowings->count(),
            'total_returned' => $borrowings->where('status', 'returned')->count(),
            'total_overdue' => $borrowings->where('status', 'borrowed')->filter(fn($b) => $b->due_date < now())->count(),
            'total_fines' => $borrowings->sum('fine_amount'),
        ];

        return view('reports.borrowing', compact('borrowings', 'stats', 'startDate', 'endDate'));
    }

    public function memberReport(Request $request)
    {
        $members = Member::withCount(['borrowings', 'activeBorrowings'])
            ->withSum('borrowings', 'fine_amount')
            ->get();

        $stats = [
            'total_members' => $members->count(),
            'active_members' => $members->where('status', 'active')->count(),
            'expired_members' => $members->where('status', 'expired')->count(),
            'by_type' => [
                'standard' => $members->where('membership_type', 'standard')->count(),
                'premium' => $members->where('membership_type', 'premium')->count(),
                'student' => $members->where('membership_type', 'student')->count(),
            ],
        ];

        return view('reports.members', compact('members', 'stats'));
    }

    public function bookReport(Request $request)
    {
        $books = Book::withCount('borrowings')
            ->with('category')
            ->get();

        $stats = [
            'total_books' => $books->count(),
            'total_copies' => $books->sum('total_copies'),
            'available_copies' => $books->sum('available_copies'),
            'borrowed_copies' => $books->sum('total_copies') - $books->sum('available_copies'),
        ];

        $byCategory = Category::withCount('books')
            ->having('books_count', '>', 0)
            ->get();

        $popularBooks = Book::withCount('borrowings')
            ->orderByDesc('borrowings_count')
            ->take(10)
            ->get();

        return view('reports.books', compact('books', 'stats', 'byCategory', 'popularBooks'));
    }

    public function fineReport(Request $request)
    {
        $fines = Borrowing::with(['book', 'member'])
            ->where('fine_amount', '>', 0)
            ->latest()
            ->get();

        $stats = [
            'total_fines' => $fines->sum('fine_amount'),
            'collected_fines' => $fines->where('fine_paid', true)->sum('fine_amount'),
            'pending_fines' => $fines->where('fine_paid', false)->sum('fine_amount'),
        ];

        return view('reports.fines', compact('fines', 'stats'));
    }
}
