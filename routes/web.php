<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BooksController;
use App\Http\Controllers\BorrowingsController;
use App\Http\Controllers\MembersController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
});

Route::get('/test', function () {
    return view('emails.soa', [
        'account' => \App\Models\Account::first()
    ]);
});

Route::get('/dashboard', function () {
    $totalMembers = \App\Models\Member::count();
    $totalBooks = \App\Models\Book::count();
    $availableBooks = \App\Models\Book::where('status', 'available')->count();
    $totalBorrowings = \App\Models\Borrowing::count();
    $activeBorrowings = \App\Models\Borrowing::where('status', 'borrowed')->count();
    $overdueBorrowings = \App\Models\Borrowing::where('status', 'overdue')->count();
    $recentBorrowings = \App\Models\Borrowing::with('member', 'book')->latest()->take(5)->get();

    return view('dashboard', compact(
        'totalMembers',
        'totalBooks',
        'availableBooks',
        'totalBorrowings',
        'activeBorrowings',
        'overdueBorrowings',
        'recentBorrowings'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Library System Routes

    // Book routes
    Route::resource('books', BooksController::class);

    // Member routes
    Route::resource('members', MembersController::class);

    // Borrowing routes
    Route::resource('borrowings', BorrowingsController::class);

    // Borrow book
    Route::post('/borrowings/{book}/borrow', [BorrowingsController::class, 'borrowBook'])->name('borrowings.borrow');

    // Return book
    Route::post('/borrowings/{borrowing}/return', [BorrowingsController::class, 'returnBook'])->name('borrowings.return');

    // Send due date reminder
    Route::post('/borrowings/{borrowing}/send-reminder', [BorrowingsController::class, 'sendReminder'])->name('borrowings.sendReminder');

    // Send overdue notice
    Route::post('/borrowings/{borrowing}/send-overdue-notice', [BorrowingsController::class, 'sendOverdueNotice'])->name('borrowings.sendOverdueNotice');

    // Report routes
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('/reports/generate-pdf', [ReportController::class, 'generatePdf'])->name('reports.generatePdf');
});

require __DIR__.'/auth.php';
