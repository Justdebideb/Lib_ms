<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Borrowing;

class BorrowingsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $borrowings = Borrowing::with('member', 'book')->latest()->get();

        // Calculate statistics
        $totalBorrowings = $borrowings->count();
        $activeBorrowings = $borrowings->where('status', 'borrowed')->count();
        $returnedBorrowings = $borrowings->where('status', 'returned')->count();
        $overdueBorrowings = $borrowings->where('status', 'overdue')->count();

        return view('borrowings.index', compact('borrowings', 'totalBorrowings', 'activeBorrowings', 'returnedBorrowings', 'overdueBorrowings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $members = \App\Models\Member::orderBy('name')->get();
        $books = \App\Models\Book::with('author')->where('available_copies', '>', 0)->orderBy('title')->get();

        return view('borrowings.create', compact('members', 'books'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'book_id' => 'required|exists:books,id',
            'quantity' => 'required|integer|min:1',
            'borrowed_date' => 'required|date',
            'due_date' => 'required|date|after:borrowed_date',
            'fine_amount' => 'nullable|numeric|min:0',
        ]);

        // Check if enough copies are available
        $book = \App\Models\Book::findOrFail($validated['book_id']);
        if ($book->available_copies < $validated['quantity']) {
            return redirect()->back()
                ->withInput()
                ->with('error', "Only {$book->available_copies} copies available. You requested {$validated['quantity']} copies.");
        }

        // Create borrowing records for each copy
        $borrowingNumber = 'BRW' . date('Y') . str_pad(Borrowing::count() + 1, 6, '0', STR_PAD_LEFT);

        for ($i = 0; $i < $validated['quantity']; $i++) {
            Borrowing::create([
                'member_id' => $validated['member_id'],
                'book_id' => $validated['book_id'],
                'borrowing_number' => $borrowingNumber . ($validated['quantity'] > 1 ? '-' . ($i + 1) : ''),
                'borrowed_date' => $validated['borrowed_date'],
                'due_date' => $validated['due_date'],
                'fine_amount' => $validated['fine_amount'] ?? 0,
                'status' => 'borrowed',
                'processed_by' => auth()->id(),
            ]);
        }

        return redirect()->route('borrowings.index')
            ->with('success', "Successfully borrowed {$validated['quantity']} copy/copies of '{$book->title}'.");
    }

    /**
     * Display the specified resource.
     */
    public function show(Borrowing $borrowing)
    {
        $borrowing->load('member', 'book.author', 'book.category');
        return view('borrowings.show', compact('borrowing'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Borrowing $borrowing)
    {
        $members = \App\Models\Member::orderBy('name')->get();
        $books = \App\Models\Book::with('author')->orderBy('title')->get();

        return view('borrowings.edit', compact('borrowing', 'members', 'books'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Borrowing $borrowing)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'book_id' => 'required|exists:books,id',
            'borrowed_date' => 'required|date',
            'due_date' => 'required|date|after:borrowed_date',
            'returned_date' => 'nullable|date|after:borrowed_date',
            'fine_amount' => 'nullable|numeric|min:0',
            'status' => 'required|in:borrowed,returned,overdue',
        ]);

        $borrowing->update($validated);

        return redirect()->route('borrowings.index')
            ->with('success', 'Borrowing updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Borrowing $borrowing)
    {
        $borrowing->delete();

        return redirect()->route('borrowings.index')
            ->with('success', 'Borrowing deleted successfully.');
    }

    /**
     * Borrow a book.
     */
    public function borrowBook(Request $request, Book $book)
    {
        if ($book->available_copies <= 0) {
            return redirect()->back()
                ->with('error', 'No copies available for this book.');
        }

        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'due_date' => 'required|date|after:today',
        ]);

        Borrowing::create([
            'member_id' => $validated['member_id'],
            'book_id' => $book->id,
            'borrowed_date' => now(),
            'due_date' => $validated['due_date'],
            'status' => 'borrowed',
        ]);

        // Decrement available copies
        $book->decrement('available_copies');

        return redirect()->route('borrowings.index')
            ->with('success', 'Book borrowed successfully.');
    }

    /**
     * Return a book.
     */
    public function returnBook(Borrowing $borrowing)
    {
        if ($borrowing->status === 'returned') {
            return redirect()->back()
                ->with('error', 'This book has already been returned.');
        }

        $borrowing->update([
            'status' => 'returned',
            'returned_date' => now(),
        ]);

        // Increment available copies
        $borrowing->book->increment('available_copies');

        return redirect()->route('borrowings.index')
            ->with('success', 'Book returned successfully.');
    }

    /**
     * Send due date reminder.
     */
    public function sendReminder(Borrowing $borrowing)
    {
        // Logic to send reminder email
        // This would integrate with your email system

        return redirect()->back()
            ->with('success', 'Reminder sent successfully.');
    }

    /**
     * Send overdue notice.
     */
    public function sendOverdueNotice(Borrowing $borrowing)
    {
        // Logic to send overdue notice email
        // This would integrate with your email system

        return redirect()->back()
            ->with('success', 'Overdue notice sent successfully.');
    }
}
