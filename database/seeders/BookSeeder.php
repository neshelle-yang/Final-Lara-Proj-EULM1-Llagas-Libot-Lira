<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            ['Noli Me Tangere', 'Jose Rizal', 'Filipiniana'],
            ['El Filibusterismo', 'Jose Rizal', 'Filipiniana'],
            ['Florante at Laura', 'Francisco Balagtas', 'Filipiniana'],
            ['Dekada 70', 'Lualhati Bautista', 'Filipiniana'],
            ['Pride and Prejudice', 'Jane Austen', 'Fiction'],
            ['Frankenstein', 'Mary Shelley', 'Fiction'],
            ['The Hobbit', 'J.R.R. Tolkien', 'Fiction'],
            ['Clean Code', 'Robert C. Martin', 'Information Technology'],
            ['The Pragmatic Programmer', 'Andrew Hunt', 'Information Technology'],
            ['Database System Concepts', 'Abraham Silberschatz', 'Information Technology'],
            ['Computer Networks', 'Andrew Tanenbaum', 'Information Technology'],
            ['A Brief History of Time', 'Stephen Hawking', 'Science'],
            ['Cosmos', 'Carl Sagan', 'Science'],
            ['Sapiens', 'Yuval Noah Harari', 'History'],
            ['The Revolt of the Masses', 'Teodoro Agoncillo', 'History'],
        ];

        foreach ($books as $i => [$title, $author, $category]) {
            $available = $i % 4; // some books have 0 copies left

            // ISBNs are sample values for the demo, not the real ones
            Book::updateOrCreate(['isbn' => sprintf('978-000-000-%03d', $i + 1)], [
                'book_category_id' => Category::where('category_name', $category)->value('category_id'),
                'title' => $title,
                'author' => $author,
                'quantity' => 3,
                'available_copies' => $available,
                'shelf_location' => chr(65 + intdiv($i, 5)).'-'.($i % 5 + 1),
                'book_status' => $available > 0 ? 'Available' : 'Unavailable',
            ]);
        }
    }
}
