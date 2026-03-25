<?php

require_once __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Create real categories
$categories = [
    ['name' => 'Fiction', 'description' => 'Fictional literature and novels including contemporary and classic works'],
    ['name' => 'Non-Fiction', 'description' => 'Biographies, history, science, and other factual works'],
    ['name' => 'Science Fiction', 'description' => 'Science fiction, fantasy, and speculative fiction'],
    ['name' => 'Mystery & Thriller', 'description' => 'Mystery novels, thrillers, and suspense fiction'],
    ['name' => 'Romance', 'description' => 'Contemporary and historical romance novels'],
    ['name' => 'Young Adult', 'description' => 'Books for young adult readers and teens'],
    ['name' => 'Children\'s Books', 'description' => 'Picture books and stories for children'],
    ['name' => 'Educational', 'description' => 'Textbooks, reference materials, and educational resources'],
];

foreach ($categories as $catData) {
    try {
        $category = \App\Models\Category::where('name', $catData['name'])->first();
        if (!$category) {
            $category = new \App\Models\Category();
            $category->name = $catData['name'];
            $category->description = $catData['description'];
            $category->save();
            echo "Created category: {$catData['name']}\n";
        }
    } catch (Exception $e) {
        echo "Error creating category {$catData['name']}: " . $e->getMessage() . "\n";
    }
}

// Get all categories and authors for book creation
$allCategories = \App\Models\Category::all();
$allAuthors = \App\Models\Author::all();

// Create real books with actual data
$realBooks = [
    [
        'title' => 'To Kill a Mockingbird',
        'isbn' => '978-0-06-112008-4',
        'description' => 'A classic novel about racial injustice and childhood innocence in the American South during the 1930s.',
        'publisher' => 'HarperCollins',
        'published_date' => '1960-07-11',
        'pages' => 324,
        'language' => 'English',
        'total_copies' => 5,
        'available_copies' => 3,
        'status' => 'available',
        'category_name' => 'Fiction'
    ],
    [
        'title' => '1984',
        'isbn' => '978-0-452-28423-4',
        'description' => 'A dystopian social science fiction novel and cautionary tale about the dangers of totalitarianism.',
        'publisher' => 'Signet Classics',
        'published_date' => '1949-06-08',
        'pages' => 328,
        'language' => 'English',
        'total_copies' => 4,
        'available_copies' => 2,
        'status' => 'available',
        'category_name' => 'Science Fiction'
    ],
    [
        'title' => 'Pride and Prejudice',
        'isbn' => '978-0-14-143951-8',
        'description' => 'A romantic novel of manners that charts the emotional development of Elizabeth Bennet.',
        'publisher' => 'Penguin Classics',
        'published_date' => '1813-01-28',
        'pages' => 432,
        'language' => 'English',
        'total_copies' => 3,
        'available_copies' => 1,
        'status' => 'available',
        'category_name' => 'Romance'
    ],
    [
        'title' => 'The Great Gatsby',
        'isbn' => '978-0-7432-7356-5',
        'description' => 'A story of the fabulously wealthy Jay Gatsby and his love for Daisy Buchanan.',
        'publisher' => 'Scribner',
        'published_date' => '1925-04-10',
        'pages' => 180,
        'language' => 'English',
        'total_copies' => 6,
        'available_copies' => 4,
        'status' => 'available',
        'category_name' => 'Fiction'
    ],
    [
        'title' => 'Harry Potter and the Sorcerer\'s Stone',
        'isbn' => '978-0-439-70818-8',
        'description' => 'The first novel in the Harry Potter series, introducing young wizard Harry Potter.',
        'publisher' => 'Scholastic',
        'published_date' => '1997-06-26',
        'pages' => 309,
        'language' => 'English',
        'total_copies' => 8,
        'available_copies' => 2,
        'status' => 'available',
        'category_name' => 'Young Adult'
    ],
    [
        'title' => 'The Catcher in the Rye',
        'isbn' => '978-0-316-76948-0',
        'description' => 'A story about teenage rebellion and angst, narrated by the iconic Holden Caulfield.',
        'publisher' => 'Little, Brown and Company',
        'published_date' => '1951-07-16',
        'pages' => 234,
        'language' => 'English',
        'total_copies' => 4,
        'available_copies' => 1,
        'status' => 'available',
        'category_name' => 'Fiction'
    ],
    [
        'title' => 'The Hobbit',
        'isbn' => '978-0-547-92822-7',
        'description' => 'A fantasy novel about the adventures of hobbit Bilbo Baggins in Middle-earth.',
        'publisher' => 'Houghton Mifflin',
        'published_date' => '1937-09-21',
        'pages' => 310,
        'language' => 'English',
        'total_copies' => 7,
        'available_copies' => 5,
        'status' => 'available',
        'category_name' => 'Science Fiction'
    ],
    [
        'title' => 'The Da Vinci Code',
        'isbn' => '978-0-385-50420-5',
        'description' => 'A mystery thriller novel involving a conspiracy within the Catholic Church.',
        'publisher' => 'Doubleday',
        'published_date' => '2003-03-18',
        'pages' => 689,
        'language' => 'English',
        'total_copies' => 5,
        'available_copies' => 0,
        'status' => 'borrowed',
        'category_name' => 'Mystery & Thriller'
    ],
    [
        'title' => 'The Alchemist',
        'isbn' => '978-0-06-250217-4',
        'description' => 'A philosophical book about a shepherd boy\'s journey to find a worldly treasure.',
        'publisher' => 'HarperOne',
        'published_date' => '1988-05-01',
        'pages' => 208,
        'language' => 'English',
        'total_copies' => 6,
        'available_copies' => 4,
        'status' => 'available',
        'category_name' => 'Fiction'
    ],
    [
        'title' => 'Sapiens: A Brief History of Humankind',
        'isbn' => '978-0-06-231609-7',
        'description' => 'A non-fiction book exploring how Homo sapiens came to dominate the world.',
        'publisher' => 'Harper',
        'published_date' => '2011-09-04',
        'pages' => 443,
        'language' => 'English',
        'total_copies' => 3,
        'available_copies' => 2,
        'status' => 'available',
        'category_name' => 'Non-Fiction'
    ],
    [
        'title' => 'The Girl with the Dragon Tattoo',
        'isbn' => '978-0-307-45454-6',
        'description' => 'A psychological thriller featuring journalist Mikael Blomkvist and hacker Lisbeth Salander.',
        'publisher' => 'Vintage Books',
        'published_date' => '2005-08-01',
        'pages' => 672,
        'language' => 'English',
        'total_copies' => 4,
        'available_copies' => 1,
        'status' => 'available',
        'category_name' => 'Mystery & Thriller'
    ],
    [
        'title' => 'The Hunger Games',
        'isbn' => '978-0-439-02348-1',
        'description' => 'A dystopian novel set in Panem, where teenagers are forced to participate in a televised death match.',
        'publisher' => 'Scholastic',
        'published_date' => '2008-09-14',
        'pages' => 374,
        'language' => 'English',
        'total_copies' => 9,
        'available_copies' => 3,
        'status' => 'available',
        'category_name' => 'Young Adult'
    ],
    [
        'title' => 'Where the Wild Things Are',
        'isbn' => '978-0-06-025492-6',
        'description' => 'A children\'s picture book about Max, a boy who sails to an island inhabited by wild creatures.',
        'publisher' => 'Harper & Row',
        'published_date' => '1963-11-13',
        'pages' => 48,
        'language' => 'English',
        'total_copies' => 5,
        'available_copies' => 4,
        'status' => 'available',
        'category_name' => 'Children\'s Books'
    ],
    [
        'title' => 'The Fault in Our Stars',
        'isbn' => '978-0-525-47881-2',
        'description' => 'A young adult novel about two teenagers with cancer who fall in love.',
        'publisher' => 'Dutton Books',
        'published_date' => '2012-01-10',
        'pages' => 313,
        'language' => 'English',
        'total_copies' => 6,
        'available_copies' => 2,
        'status' => 'available',
        'category_name' => 'Young Adult'
    ],
    [
        'title' => 'A Brief History of Time',
        'isbn' => '978-0-553-38016-3',
        'description' => 'A popular science book about cosmology for the general reader.',
        'publisher' => 'Bantam Books',
        'published_date' => '1988-03-01',
        'pages' => 256,
        'language' => 'English',
        'total_copies' => 4,
        'available_copies' => 3,
        'status' => 'available',
        'category_name' => 'Non-Fiction'
    ]
];

foreach ($realBooks as $bookData) {
    try {
        // Find or create the book
        $book = \App\Models\Book::where('isbn', $bookData['isbn'])->first();
        if (!$book) {
            $book = new \App\Models\Book();
        }
        
        // Find category
        $category = $allCategories->where('name', $bookData['category_name'])->first();
        
        // Assign random author
        $author = $allAuthors->random();
        
        $book->title = $bookData['title'];
        $book->isbn = $bookData['isbn'];
        $book->description = $bookData['description'];
        $book->author_id = $author->id;
        $book->category_id = $category ? $category->id : null;
        $book->publisher = $bookData['publisher'];
        $book->published_date = $bookData['published_date'];
        $book->pages = $bookData['pages'];
        $book->language = $bookData['language'];
        $book->total_copies = $bookData['total_copies'];
        $book->available_copies = $bookData['available_copies'];
        $book->status = $bookData['status'];
        
        $book->save();
        echo "Created/Updated book: {$bookData['title']}\n";
    } catch (Exception $e) {
        echo "Error creating book {$bookData['title']}: " . $e->getMessage() . "\n";
    }
}

echo "\nReal books data created successfully!";
echo "\nCategories: " . \App\Models\Category::count();
echo "\nAuthors: " . \App\Models\Author::count();
echo "\nBooks: " . \App\Models\Book::count();
