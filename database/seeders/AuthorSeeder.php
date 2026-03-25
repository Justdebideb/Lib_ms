<?php

namespace Database\Seeders;

use App\Models\Author;
use Illuminate\Database\Seeder;

class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $authors = [
            ['name' => 'Stephen King', 'biography' => 'American author of horror, supernatural fiction, suspense, and fantasy novels.'],
            ['name' => 'J.K. Rowling', 'biography' => 'British author, best known for writing the Harry Potter fantasy series.'],
            ['name' => 'George Orwell', 'biography' => 'English novelist and essayist, journalist and critic, famous for "1984" and "Animal Farm".'],
            ['name' => 'Jane Austen', 'biography' => 'English novelist known primarily for her six major novels.'],
            ['name' => 'Mark Twain', 'biography' => 'American writer, humorist, entrepreneur, publisher, and lecturer.'],
            ['name' => 'Ernest Hemingway', 'biography' => 'American novelist, short-story writer, and journalist.'],
            ['name' => 'William Shakespeare', 'biography' => 'English playwright, poet, and actor, regarded as the greatest writer in the English language.'],
            ['name' => 'Agatha Christie', 'biography' => 'English writer known for her 66 detective novels and 14 short story collections.'],
            ['name' => 'J.R.R. Tolkien', 'biography' => 'English writer, poet, philologist, and academic, best known for "The Hobbit" and "The Lord of the Rings".'],
            ['name' => 'Dan Brown', 'biography' => 'American author best known for thriller novels, including the Robert Langdon novels.'],
            ['name' => 'Suzanne Collins', 'biography' => 'American television writer and author, best known for authoring "The Hunger Games" series.'],
            ['name' => 'John Grisham', 'biography' => 'American novelist, lawyer, and former member of the Mississippi House of Representatives.'],
            ['name' => 'Nora Roberts', 'biography' => 'American bestselling author of more than 209 romance novels.'],
            ['name' => 'James Patterson', 'biography' => 'American author and philanthropist, known for his thriller novels.'],
            ['name' => 'Gillian Flynn', 'biography' => 'American writer known for her thriller novels "Sharp Objects", "Dark Places", and "Gone Girl".'],
            ['name' => 'Paulo Coelho', 'biography' => 'Brazilian lyricist and novelist, best known for his novel "The Alchemist".'],
            ['name' => 'Gabriel García Márquez', 'biography' => 'Colombian novelist, short-story writer, and journalist, known for "One Hundred Years of Solitude".'],
            ['name' => 'Haruki Murakami', 'biography' => 'Japanese writer and translator, known for works blending surrealism and realism.'],
            ['name' => 'Margaret Atwood', 'biography' => 'Canadian poet, novelist, literary critic, essayist, and environmental activist.'],
            ['name' => 'Isaac Asimov', 'biography' => 'American writer and professor of biochemistry, known for science fiction works.'],
            ['name' => 'Arthur C. Clarke', 'biography' => 'British science fiction writer, science writer, and futurist.'],
            ['name' => 'Ray Bradbury', 'biography' => 'American author and screenwriter, known for "Fahrenheit 451" and "The Martian Chronicles".'],
            ['name' => 'Philip K. Dick', 'biography' => 'American science fiction writer known for his influential novels and short stories.'],
            ['name' => 'Ursula K. Le Guin', 'biography' => 'American author of novels, children\'s books, and short stories, mainly in the genres of fantasy and science fiction.'],
            ['name' => 'Frank Herbert', 'biography' => 'American science fiction author, best known for the 1965 novel "Dune".'],
            ['name' => 'C.S. Lewis', 'biography' => 'British writer and lay theologian, known for "The Chronicles of Narnia".'],
            ['name' => 'Roald Dahl', 'biography' => 'British novelist, short-story writer, poet, and screenwriter.'],
            ['name' => 'Dr. Seuss', 'biography' => 'American children\'s author, political cartoonist, and animator.'],
            ['name' => 'Beatrix Potter', 'biography' => 'English writer, illustrator, natural scientist, and conservationist.'],
            ['name' => 'E.B. White', 'biography' => 'American writer known for children\'s books including "Charlotte\'s Web".'],
        ];

        foreach ($authors as $author) {
            Author::firstOrCreate([
                'name' => $author['name']
            ], [
                'biography' => $author['biography']
            ]);
        }
    }
}
