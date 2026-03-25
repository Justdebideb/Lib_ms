<?php

require_once __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Create sample members
$members = [
    ['name' => 'John Doe', 'email' => 'john.doe@example.com', 'member_id' => 'MEM001'],
    ['name' => 'Jane Smith', 'email' => 'jane.smith@example.com', 'member_id' => 'MEM002'],
    ['name' => 'Robert Johnson', 'email' => 'r.johnson@example.com', 'member_id' => 'MEM003'],
    ['name' => 'Emily Davis', 'email' => 'emily.davis@example.com', 'member_id' => 'MEM004'],
    ['name' => 'Michael Wilson', 'email' => 'm.wilson@example.com', 'member_id' => 'MEM005'],
];

foreach ($members as $memberData) {
    try {
        $member = new \App\Models\Member();
        $member->name = $memberData['name'];
        $member->email = $memberData['email'];
        $member->member_id = $memberData['member_id'];
        $member->membership_date = now()->subDays(rand(1, 180));
        $member->status = 'active';
        $member->save();
    } catch (Exception $e) {
        // Skip if already exists
    }
}

// Create sample authors
$authors = [
    ['name' => 'Jane Smith', 'biography' => 'Award-winning author of fiction novels'],
    ['name' => 'Robert Johnson', 'biography' => 'Science fiction and mystery writer'],
    ['name' => 'Emily Davis', 'biography' => 'Contemporary romance and drama'],
    ['name' => 'Michael Wilson', 'biography' => 'Historical fiction and non-fiction'],
    ['name' => 'Sarah Brown', 'biography' => 'Children\'s books and young adult fiction'],
];

foreach ($authors as $authorData) {
    try {
        $author = new \App\Models\Author();
        $author->name = $authorData['name'];
        $author->biography = $authorData['biography'];
        $author->birth_date = now()->subYears(rand(30, 70));
        $author->nationality = ['American', 'British', 'Canadian', 'Australian'][rand(0, 3)];
        $author->save();
    } catch (Exception $e) {
        // Skip if already exists
    }
}

// Create sample books
$bookTitles = [
    'The Great Adventure',
    'Mystery of the Lost City',
    'The Digital Age',
    'Romance in Paris',
    'Children of Tomorrow',
    'The Last Detective',
    'Science and Society',
    'History Revisited',
    'The Art of Cooking',
    'Space Exploration'
];

for ($i = 0; $i < 10; $i++) {
    try {
        $book = new \App\Models\Book();
        $book->save();
    } catch (Exception $e) {
        // Skip if error
    }
}

// Create sample borrowings
$statuses = ['borrowed', 'returned', 'overdue'];
$allMembers = \App\Models\Member::all();
$allBooks = \App\Models\Book::all();

for ($i = 0; $i < 8; $i++) {
    if ($allMembers->count() > 0 && $allBooks->count() > 0) {
        try {
            $borrowing = new \App\Models\Borrowing();
            $borrowing->member_id = $allMembers->random()->id;
            $borrowing->book_id = $allBooks->random()->id;
            $borrowing->borrowing_number = 'BRW' . str_pad($i + 1, 3, '0', STR_PAD_LEFT);
            $borrowing->borrowed_date = now()->subDays(rand(1, 30));
            $borrowing->due_date = now()->subDays(rand(-10, 20));

            $status = $statuses[rand(0, 2)];
            $borrowing->status = $status;

            if ($status === 'returned') {
                $borrowing->returned_date = now()->subDays(rand(1, 25));
            }

            $borrowing->fine_amount = $status === 'overdue' ? rand(10, 100) : 0;
            $borrowing->save();
        } catch (Exception $e) {
            // Skip if error
        }
    }
}

echo "Sample data created successfully!";
echo "\nMembers: " . \App\Models\Member::count();
echo "\nAuthors: " . \App\Models\Author::count();
echo "\nBooks: " . \App\Models\Book::count();
echo "\nBorrowings: " . \App\Models\Borrowing::count();
