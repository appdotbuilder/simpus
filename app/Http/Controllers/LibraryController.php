<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Guest;
use App\Models\Member;
use Illuminate\Http\Request;
use Inertia\Inertia;

class LibraryController extends Controller
{
    /**
     * Display the library dashboard.
     */
    public function index()
    {
        $stats = [
            'total_books' => Book::count(),
            'total_members' => Member::count(),
            'active_borrowings' => Borrowing::borrowed()->count(),
            'overdue_borrowings' => Borrowing::where('due_date', '<', now())->where('status', 'borrowed')->count(),
            'today_visitors' => Guest::whereDate('visit_time', today())->count(),
            'available_books' => Book::sum('stock_available'),
        ];

        $recent_borrowings = Borrowing::with(['member', 'book'])
            ->latest()
            ->limit(5)
            ->get();

        $recent_guests = Guest::latest()
            ->limit(5)
            ->get();

        return Inertia::render('library-dashboard', [
            'stats' => $stats,
            'recent_borrowings' => $recent_borrowings,
            'recent_guests' => $recent_guests,
        ]);
    }
}