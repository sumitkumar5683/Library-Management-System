<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Member;
use App\Models\Borrowing;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        $query = Borrowing::with(['book', 'member', 'issuedBy']);

        if ($request->filled('search')) {
            $query->whereHas('book', function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%');
            })->orWhereHas('member', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('member_id', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $borrowings = $query->latest()->paginate(15);

        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        $books = Book::available()->get();
        $members = Member::active()->get();

        return view('borrowings.create', compact('books', 'members'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'member_id' => 'required|exists:members,id',
            'due_date' => 'required|date|after:today',
            'notes' => 'nullable|string',
        ]);

        $book = Book::findOrFail($validated['book_id']);
        $member = Member::findOrFail($validated['member_id']);

        // Check if book is available
        if (!$book->isAvailable()) {
            return back()->with('error', 'This book is not available for borrowing.');
        }

        // Check if member can borrow
        if (!$member->canBorrow()) {
            return back()->with('error', 'This member cannot borrow more books or membership has expired.');
        }

        // Check if member already has this book
        $existingBorrowing = Borrowing::where('book_id', $book->id)
            ->where('member_id', $member->id)
            ->where('status', 'borrowed')
            ->first();

        if ($existingBorrowing) {
            return back()->with('error', 'This member already has this book borrowed.');
        }

        // Create borrowing record
        Borrowing::create([
            'book_id' => $book->id,
            'member_id' => $member->id,
            'issued_by' => Auth::id(),
            'issue_date' => now(),
            'due_date' => $validated['due_date'],
            'notes' => $validated['notes'] ?? null,
            'status' => 'borrowed',
        ]);

        // Decrease available copies
        $book->decrement('available_copies');

        return redirect()->route('borrowings.index')
            ->with('success', 'Book issued successfully.');
    }

    public function show(Borrowing $borrowing)
    {
        $borrowing->load(['book', 'member', 'issuedBy', 'returnedTo']);

        return view('borrowings.show', compact('borrowing'));
    }

    public function returnBook(Borrowing $borrowing)
    {
        if ($borrowing->status !== 'borrowed') {
            return back()->with('error', 'This book has already been returned.');
        }

        // Calculate fine if overdue
        $finePerDay = Setting::get('fine_per_day', 5);
        $fineAmount = $borrowing->calculateFine($finePerDay);

        $borrowing->update([
            'return_date' => now(),
            'returned_to' => Auth::id(),
            'fine_amount' => $fineAmount,
            'status' => 'returned',
        ]);

        // Increase available copies
        $borrowing->book->increment('available_copies');

        $message = 'Book returned successfully.';
        if ($fineAmount > 0) {
            $message .= " Fine amount: ₹{$fineAmount}";
        }

        return redirect()->route('borrowings.index')
            ->with('success', $message);
    }

    public function payFine(Borrowing $borrowing)
    {
        if ($borrowing->fine_paid) {
            return back()->with('error', 'Fine has already been paid.');
        }

        $borrowing->update(['fine_paid' => true]);

        return back()->with('success', 'Fine marked as paid.');
    }

    public function overdue()
    {
        $borrowings = Borrowing::with(['book', 'member'])
            ->overdue()
            ->latest()
            ->paginate(15);

        return view('borrowings.overdue', compact('borrowings'));
    }
}
