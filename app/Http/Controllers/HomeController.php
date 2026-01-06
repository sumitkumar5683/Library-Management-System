<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Member;
use App\Models\Borrowing;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $stats = [
            'total_books' => Book::count(),
            'total_members' => Member::count(),
            'total_categories' => Category::count(),
            'total_borrowings' => Borrowing::count(),
        ];

        $featuredBooks = Book::with('category')
            ->where('available_copies', '>', 0)
            ->latest()
            ->take(8)
            ->get();

        $categories = Category::withCount('books')
            ->where('is_active', true)
            ->take(6)
            ->get();

        return view('frontend.home', compact('stats', 'featuredBooks', 'categories'));
    }

    public function catalog(Request $request)
    {
        $query = Book::with('category');

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $books = $query->latest()->paginate(12);
        $categories = Category::where('is_active', true)->get();

        return view('frontend.catalog', compact('books', 'categories'));
    }

    public function bookDetails(Book $book)
    {
        $book->load('category');
        $relatedBooks = Book::where('category_id', $book->category_id)
            ->where('id', '!=', $book->id)
            ->take(4)
            ->get();

        return view('frontend.book-details', compact('book', 'relatedBooks'));
    }

    public function about()
    {
        $stats = [
            'total_books' => Book::count(),
            'total_members' => Member::count(),
            'total_categories' => Category::count(),
        ];

        return view('frontend.about', compact('stats'));
    }

    public function contact()
    {
        return view('frontend.contact');
    }

    public function sendContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // In a real application, you would send an email here
        // For now, we'll just show a success message

        return back()->with('success', 'Thank you for your message! We will get back to you soon.');
    }
}
