<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Borrowing;
use App\Models\Book;
use App\Models\Member;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportController extends Controller
{
    // Show report form
    public function index()
    {
        return view('reports.index');
    }

    // Generate PDF report
    public function generatePdf(Request $request)
    {
        $validated = $request->validate([
            'report_type' => 'required|in:borrowing,inventory,overdue,member',
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2000|max:2100',
        ]);

        $month = $validated['month'];
        $year = $validated['year'];
        $reportType = $validated['report_type'];

        if ($reportType === 'borrowing') {
            return $this->generateBorrowingReport($month, $year);
        } elseif ($reportType === 'inventory') {
            return $this->generateInventoryReport();
        } elseif ($reportType === 'member') {
            return $this->generateMemberReport();
        } else {
            return $this->generateOverdueReport();
        }
    }

    private function generateBorrowingReport($month, $year)
    {
        // Get borrowings for selected month/year
        $borrowings = Borrowing::with('member', 'book')
            ->whereYear('borrowed_date', $year)
            ->whereMonth('borrowed_date', $month)
            ->orderBy('borrowed_date')
            ->get();

        // Prepare data
        $reportData = [];
        $totalBorrowings = $borrowings->count();
        $totalReturned = $borrowings->where('status', 'returned')->count();
        $totalActive = $borrowings->where('status', 'borrowed')->count();
        $totalOverdue = $borrowings->where('status', 'overdue')->count();

        foreach ($borrowings as $borrowing) {
            $reportData[] = [
                'member_name' => $borrowing->member->name,
                'book_title' => $borrowing->book->title ?? 'Book #' . $borrowing->book->id,
                'author' => $borrowing->book->author->name ?? 'Unknown Author',
                'borrowed_date' => $borrowing->borrowed_date->format('M d, Y'),
                'due_date' => $borrowing->due_date->format('M d, Y'),
                'returned_date' => $borrowing->returned_date ? $borrowing->returned_date->format('M d, Y') : 'Not returned',
                'status' => ucfirst($borrowing->status),
                'fine_amount' => $borrowing->fine_amount > 0 ? '₱' . number_format($borrowing->fine_amount, 2) : '₱0.00',
            ];
        }

        // Generate PDF
        $pdf = Pdf::loadView('reports.borrowing-pdf', [
            'reportData' => $reportData,
            'totalBorrowings' => $totalBorrowings,
            'totalReturned' => $totalReturned,
            'totalActive' => $totalActive,
            'totalOverdue' => $totalOverdue,
            'month' => Carbon::createFromDate($year, $month)->format('F'),
            'year' => $year,
        ]);

        return $pdf->download("Borrowing_Report_{$month}_{$year}.pdf");
    }

    private function generateInventoryReport()
    {
        // Get all books
        $books = Book::withCount(['borrowings' => function($query) {
                $query->where('status', 'borrowed');
            }])
            ->get();

        $reportData = [];
        $totalBooks = $books->count();

        foreach ($books as $book) {
            $reportData[] = [
                'title' => $book->title ?? 'Book #' . $book->id,
                'author' => $book->author->name ?? 'Unknown Author',
                'category' => $book->category->name ?? 'Uncategorized',
                'isbn' => $book->isbn ?? 'N/A',
                'total_copies' => $book->total_copies ?? 1,
                'available_copies' => $book->available_copies ?? 1,
                'times_borrowed' => $book->borrowings_count,
                'status' => ucfirst($book->status ?? 'available'),
            ];
        }

        // Generate PDF
        $pdf = Pdf::loadView('reports.inventory-pdf', [
            'reportData' => $reportData,
            'totalBooks' => $totalBooks,
            'generatedDate' => now()->format('F d, Y'),
        ]);

        return $pdf->download("Inventory_Report_" . now()->format('Y-m-d') . ".pdf");
    }

    private function generateOverdueReport()
    {
        // Get all overdue borrowings
        $overdueBorrowings = Borrowing::with('member', 'book')
            ->where('status', 'overdue')
            ->orWhere(function($query) {
                $query->where('status', 'borrowed')
                      ->where('due_date', '<', now());
            })
            ->orderBy('due_date')
            ->get();

        $reportData = [];
        $totalOverdue = $overdueBorrowings->count();
        $totalFines = $overdueBorrowings->sum('fine_amount');

        foreach ($overdueBorrowings as $borrowing) {
            $daysOverdue = $borrowing->due_date->diffInDays(now(), false);
            $reportData[] = [
                'member_name' => $borrowing->member->name,
                'book_title' => $borrowing->book->title ?? 'Book #' . $borrowing->book->id,
                'author' => $borrowing->book->author->name ?? 'Unknown Author',
                'borrowed_date' => $borrowing->borrowed_date->format('M d, Y'),
                'due_date' => $borrowing->due_date->format('M d, Y'),
                'days_overdue' => $daysOverdue > 0 ? $daysOverdue : 0,
                'fine_amount' => '₱' . number_format($borrowing->fine_amount, 2),
                'fine_paid' => $borrowing->fine_paid ? 'Yes' : 'No',
            ];
        }

        // Generate PDF
        $pdf = Pdf::loadView('reports.overdue-pdf', [
            'reportData' => $reportData,
            'totalOverdue' => $totalOverdue,
            'totalFines' => $totalFines,
            'generatedDate' => now()->format('F d, Y'),
        ]);

        return $pdf->download("Overdue_Report_" . now()->format('Y-m-d') . ".pdf");
    }

    private function generateMemberReport()
    {
        // Get all members with their borrowing statistics
        $members = Member::withCount(['borrowings' => function($query) {
                $query->whereYear('borrowed_date', now()->year);
            }])
            ->with(['borrowings' => function($query) {
                $query->whereYear('borrowed_date', now()->year)
                      ->with('book');
            }])
            ->get();

        $reportData = [];
        $totalMembers = $members->count();
        $activeMembers = $members->where('borrowings_count', '>', 0)->count();

        foreach ($members as $member) {
            $currentBorrowings = $member->borrowings->where('status', 'borrowed')->count();
            $overdueBorrowings = $member->borrowings->where('status', 'overdue')->count();
            $totalFines = $member->borrowings->sum('fine_amount');

            $reportData[] = [
                'name' => $member->name,
                'email' => $member->email,
                'phone' => $member->phone ?? 'N/A',
                'address' => $member->address ?? 'N/A',
                'membership_date' => $member->created_at->format('M d, Y'),
                'total_borrowings' => $member->borrowings_count,
                'current_borrowings' => $currentBorrowings,
                'overdue_borrowings' => $overdueBorrowings,
                'total_fines' => '₱' . number_format($totalFines, 2),
                'status' => $member->status ?? 'Active',
            ];
        }

        // Generate PDF
        $pdf = Pdf::loadView('reports.member-pdf', [
            'reportData' => $reportData,
            'totalMembers' => $totalMembers,
            'activeMembers' => $activeMembers,
            'year' => now()->year,
            'generatedDate' => now()->format('F d, Y'),
        ]);

        return $pdf->download("Member_Report_" . now()->format('Y-m-d') . ".pdf");
    }
}
