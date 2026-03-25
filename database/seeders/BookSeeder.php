<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = [
            [
                'title' => '1984',
                'author_id' => 1,
                'category_id' => 1,
                'isbn' => '978-0451524935',
                'published_date' => '1949-06-08',
                'description' => 'A dystopian social science fiction novel and cautionary tale.',
                'total_copies' => 5,
                'available_copies' => 2,
                'status' => 'available',
            ],
            [
                'title' => 'To Kill a Mockingbird',
                'author_id' => 2,
                'category_id' => 1,
                'isbn' => '978-0061120084',
                'published_date' => '1960-07-11',
                'description' => 'A novel about racial injustice and childhood innocence.',
                'total_copies' => 3,
                'available_copies' => 3,
                'status' => 'available',
            ],
            [
                'title' => 'The Great Gatsby',
                'author_id' => 3,
                'category_id' => 1,
                'isbn' => '978-0743273565',
                'published_date' => '1925-04-10',
                'description' => 'A story about the Jazz Age in the United States.',
                'total_copies' => 4,
                'available_copies' => 1,
                'status' => 'available',
            ],
            [
                'title' => 'Pride and Prejudice',
                'author_id' => 4,
                'category_id' => 2,
                'isbn' => '978-0141439518',
                'published_date' => '1813-01-28',
                'description' => 'A romantic novel of manners.',
                'total_copies' => 2,
                'available_copies' => 2,
                'status' => 'available',
            ],
            [
                'title' => 'The Catcher in the Rye',
                'author_id' => 5,
                'category_id' => 1,
                'isbn' => '978-0316769174',
                'published_date' => '1951-07-16',
                'description' => 'A story about teenage rebellion and angst.',
                'total_copies' => 3,
                'available_copies' => 0,
                'status' => 'unavailable',
            ],
            [
                'title' => 'Harry Potter and the Sorcerer\'s Stone',
                'author_id' => 6,
                'category_id' => 3,
                'isbn' => '978-0439708180',
                'published_date' => '1997-06-26',
                'description' => 'The first book in the Harry Potter series.',
                'total_copies' => 10,
                'available_copies' => 8,
                'status' => 'available',
            ],
            [
                'title' => 'The Hobbit',
                'author_id' => 7,
                'category_id' => 3,
                'isbn' => '978-0547928227',
                'published_date' => '1937-09-21',
                'description' => 'A fantasy novel about a hobbit\'s adventure.',
                'total_copies' => 4,
                'available_copies' => 4,
                'status' => 'available',
            ],
            [
                'title' => 'Brave New World',
                'author_id' => 8,
                'category_id' => 1,
                'isbn' => '978-0060850524',
                'published_date' => '1932-08-30',
                'description' => 'A dystopian novel set in a futuristic World State.',
                'total_copies' => 2,
                'available_copies' => 2,
                'status' => 'available',
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
