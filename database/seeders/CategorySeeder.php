<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            // Fiction Categories
            ['name' => 'Fiction', 'description' => 'General fiction works'],
            ['name' => 'Science Fiction', 'description' => 'Futuristic and speculative fiction'],
            ['name' => 'Fantasy', 'description' => 'Magic and supernatural fiction'],
            ['name' => 'Mystery', 'description' => 'Detective and mystery stories'],
            ['name' => 'Thriller', 'description' => 'Suspense and thriller novels'],
            ['name' => 'Romance', 'description' => 'Romantic fiction'],
            ['name' => 'Historical Fiction', 'description' => 'Fiction set in historical periods'],
            ['name' => 'Horror', 'description' => 'Horror and supernatural fiction'],
            ['name' => 'Adventure', 'description' => 'Adventure and action fiction'],
            ['name' => 'Dystopian Fiction', 'description' => 'Dystopian and post-apocalyptic fiction'],
            
            // Non-Fiction Categories
            ['name' => 'Non-Fiction', 'description' => 'General non-fiction works'],
            ['name' => 'Biography', 'description' => 'Life stories and biographies'],
            ['name' => 'Autobiography', 'description' => 'Self-written life stories'],
            ['name' => 'History', 'description' => 'Historical works and documentation'],
            ['name' => 'Science', 'description' => 'Scientific and technical books'],
            ['name' => 'Technology', 'description' => 'Technology and computing books'],
            ['name' => 'Self-Help', 'description' => 'Personal development and self-improvement'],
            ['name' => 'Business', 'description' => 'Business and economics'],
            ['name' => 'Psychology', 'description' => 'Psychology and mental health'],
            ['name' => 'Philosophy', 'description' => 'Philosophical works'],
            
            // Academic Categories
            ['name' => 'Education', 'description' => 'Educational materials and textbooks'],
            ['name' => 'Reference', 'description' => 'Reference books and guides'],
            ['name' => 'Research', 'description' => 'Academic research papers'],
            ['name' => 'Mathematics', 'description' => 'Mathematical works'],
            ['name' => 'Physics', 'description' => 'Physics and physical sciences'],
            ['name' => 'Chemistry', 'description' => 'Chemistry and chemical sciences'],
            ['name' => 'Biology', 'description' => 'Biology and life sciences'],
            
            // Arts and Literature
            ['name' => 'Literature', 'description' => 'Literary works and criticism'],
            ['name' => 'Poetry', 'description' => 'Poetry collections'],
            ['name' => 'Drama', 'description' => 'Plays and dramatic works'],
            ['name' => 'Art', 'description' => 'Art history and techniques'],
            ['name' => 'Music', 'description' => 'Music theory and history'],
            ['name' => 'Film', 'description' => 'Film studies and cinema'],
            
            // Lifestyle Categories
            ['name' => 'Cooking', 'description' => 'Cookbooks and recipes'],
            ['name' => 'Travel', 'description' => 'Travel guides and stories'],
            ['name' => 'Health', 'description' => 'Health and wellness'],
            ['name' => 'Fitness', 'description' => 'Exercise and fitness'],
            ['name' => 'Parenting', 'description' => 'Parenting and child care'],
            ['name' => 'Gardening', 'description' => 'Gardening and horticulture'],
            ['name' => 'Pets', 'description' => 'Pet care and animals'],
            
            // Children Categories
            ['name' => "Children's Books", 'description' => 'Books for children'],
            ['name' => "Young Adult", 'description' => 'Young adult fiction'],
            ['name' => "Picture Books", 'description' => 'Picture books for young children'],
            ['name' => "Early Readers", 'description' => 'Books for early readers'],
            
            // Other Categories
            ['name' => 'Religion', 'description' => 'Religious and spiritual works'],
            ['name' => 'Spirituality', 'description' => 'Spiritual and meditation books'],
            ['name' => 'Sports', 'description' => 'Sports and athletics'],
            ['name' => 'Politics', 'description' => 'Political science and current affairs'],
            ['name' => 'Economics', 'description' => 'Economics and finance'],
            ['name' => 'Law', 'description' => 'Legal studies and law'],
            ['name' => 'Medicine', 'description' => 'Medical and health sciences'],
            ['name' => 'Engineering', 'description' => 'Engineering and technical fields'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate([
                'name' => $category['name']
            ], [
                'description' => $category['description']
            ]);
        }
    }
}
