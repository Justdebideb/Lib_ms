<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Member;
use App\Models\Author;
use App\Models\Category;
use App\Models\Book;
use App\Models\Borrowing;

class SampleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample members
        $member1 = Member::create([
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'phone' => '123-456-7890',
            'address' => '123 Main St, City',
            'member_id' => 'MEM001',
            'membership_date' => now()->subMonths(6),
            'status' => 'active'
        ]);

        $member2 = Member::create([
            'name' => 'Jane Smith',
            'email' => 'jane.smith@example.com',
            'phone' => '234-567-8901',
            'address' => '456 Oak Ave, Town',
            'member_id' => 'MEM002',
            'membership_date' => now()->subMonths(3),
            'status' => 'active'
        ]);

        // Create sample authors
        $author1 = Author::create([
            'name' => 'Jane Smith',
            'biography' => 'Award-winning author of fiction novels',
            'birth_date' => '1975-05-15',
            'nationality' => 'American'
        ]);

        $author2 = Author::create([
            'name' => 'Robert Johnson',
            'biography' => 'Science fiction and mystery writer',
            'birth_date' => '1980-08-22',
            'nationality' => 'British'
        ]);

        // Create sample categories with proper names
        $category1 = Category::create([
            'name' => 'Fiction',
            'description' => 'General fiction works'
        ]);

        $category2 = Category::create([
            'name' => 'Science Fiction',
            'description' => 'Futuristic and speculative fiction'
        ]);

        $category3 = Category::create([
            'name' => 'Mystery',
            'description' => 'Detective and mystery stories'
        ]);

        // Create sample books with proper data
        $book1 = Book::create([
            'title' => 'The Mystery of the Lost Treasure',
            'isbn' => '978-0-123456-78-1',
            'author_id' => $author1->id,
            'category_id' => $category3->id,
            'description' => 'A thrilling mystery novel about a hidden treasure.',
            'total_copies' => 5,
            'available_copies' => 2,
            'status' => 'available'
        ]);

        $book2 = Book::create([
            'title' => 'Stars Beyond Tomorrow',
            'isbn' => '978-0-123456-78-2',
            'author_id' => $author2->id,
            'category_id' => $category2->id,
            'description' => 'An epic science fiction adventure in deep space.',
            'total_copies' => 3,
            'available_copies' => 3,
            'status' => 'available'
        ]);

        $book3 = Book::create([
            'title' => 'Whispers in the Wind',
            'isbn' => '978-0-123456-78-3',
            'author_id' => $author1->id,
            'category_id' => $category1->id,
            'description' => 'A touching story of love and loss.',
            'total_copies' => 4,
            'available_copies' => 1,
            'status' => 'available'
        ]);

        // Create sample borrowings
        Borrowing::create([
            'member_id' => $member1->id,
            'book_id' => $book1->id,
            'borrowed_date' => now()->subDays(5),
            'due_date' => now()->addDays(2),
            'fine_amount' => 0,
            'status' => 'borrowed'
        ]);

        Borrowing::create([
            'member_id' => $member2->id,
            'book_id' => $book2->id,
            'borrowed_date' => now()->subDays(10),
            'due_date' => now()->subDays(3),
            'returned_date' => now()->subDays(1),
            'fine_amount' => 0,
            'status' => 'returned'
        ]);

        Borrowing::create([
            'member_id' => $member1->id,
            'book_id' => $book3->id,
            'borrowed_date' => now()->subDays(15),
            'due_date' => now()->subDays(7),
            'returned_date' => now()->subDays(6),
            'fine_amount' => 50.00,
            'status' => 'overdue'
        ]);
    }
}
