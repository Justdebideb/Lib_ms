<?php

namespace App\Observers;

use App\Mail\BorrowingCreated;
use App\Models\Borrowing;
use Illuminate\Support\Facades\Mail;

class BorrowingObserver
{
    /**
     * Handle the Borrowing "created" event.
     */
    public function created(Borrowing $borrowing): void
    {
        // Decrease available copies when a book is borrowed
        if ($borrowing->status === 'borrowed') {
            $book = $borrowing->book;
            $book->decrement('available_copies');

            // Update book status if no copies are available
            if ($book->available_copies <= 0) {
                $book->update(['status' => 'unavailable']);
            }

            // Send confirmation email to member
            try {
                Mail::to($borrowing->member->email)->send(new BorrowingCreated($borrowing));
            } catch (\Exception $e) {
                // Log error but don't stop the process
                \Log::error('Failed to send borrowing confirmation email: ' . $e->getMessage());
            }
        }
    }

    /**
     * Handle the Borrowing "updated" event.
     */
    public function updated(Borrowing $borrowing): void
    {
        // Handle book return
        if ($borrowing->wasChanged('status') && $borrowing->status === 'returned') {
            $book = $borrowing->book;
            $book->increment('available_copies');

            // Update book status to available if it was unavailable
            if ($book->status === 'unavailable') {
                $book->update(['status' => 'available']);
            }
        }

        // Handle status change from borrowed to overdue
        if ($borrowing->wasChanged('status') && $borrowing->status === 'overdue') {
            // Calculate and update fine
            $borrowing->fine_amount = $borrowing->calculateFine();
            $borrowing->saveQuietly(); // Save without triggering observer again
        }
    }

    /**
     * Handle the Borrowing "deleted" event.
     */
    public function deleted(Borrowing $borrowing): void
    {
        // Restore available copies if a borrowing record is deleted while book is still borrowed
        if ($borrowing->status === 'borrowed') {
            $book = $borrowing->book;
            $book->increment('available_copies');

            if ($book->status === 'unavailable') {
                $book->update(['status' => 'available']);
            }
        }
    }

    /**
     * Handle the Borrowing "restored" event.
     */
    public function restored(Borrowing $borrowing): void
    {
        // Decrease available copies when a borrowing is restored
        if ($borrowing->status === 'borrowed') {
            $book = $borrowing->book;
            $book->decrement('available_copies');

            if ($book->available_copies === 0) {
                $book->update(['status' => 'unavailable']);
            }
        }
    }

    /**
     * Handle the Borrowing "force deleted" event.
     */
    public function forceDeleted(Borrowing $borrowing): void
    {
        // Same logic as deleted event
        $this->deleted($borrowing);
    }
}
