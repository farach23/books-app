<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $books = [
            [
                'title' => 'Laskar Pelangi',
                'author' => 'Andrea Hirata',
                'publisher' => 'Bentang Pustaka',
                'published_at' => '2005-09-01',
                'isbn' => '9789791227207',
                'stock' => 12,
                'description' => 'Novel inspiratif tentang persahabatan dan pendidikan.',
                'category' => 'Novel',
                'shelf_location' => 'A1-01',
                'loan_status' => 'available',
            ],
            [
                'title' => 'Bumi Manusia',
                'author' => 'Pramoedya Ananta Toer',
                'publisher' => 'Hasta Mitra',
                'published_at' => '1980-01-01',
                'isbn' => '9789799731232',
                'stock' => 5,
                'description' => 'Bagian pertama dari Tetralogi Buru.',
                'category' => 'Sastra',
                'shelf_location' => 'A1-02',
                'loan_status' => 'borrowed',
            ],
            [
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'publisher' => 'Prentice Hall',
                'published_at' => '2008-08-01',
                'isbn' => '9780132350884',
                'stock' => 7,
                'description' => 'Panduan praktik menulis kode yang bersih.',
                'category' => 'Teknologi',
                'shelf_location' => 'B2-03',
                'loan_status' => 'available',
            ],
            [
                'title' => 'Atomic Habits',
                'author' => 'James Clear',
                'publisher' => 'Avery',
                'published_at' => '2018-10-16',
                'isbn' => '9780735211292',
                'stock' => 9,
                'description' => 'Strategi membangun kebiasaan kecil yang konsisten.',
                'category' => 'Pengembangan Diri',
                'shelf_location' => 'C3-01',
                'loan_status' => 'reserved',
            ],
            [
                'title' => 'Filosofi Teras',
                'author' => 'Henry Manampiring',
                'publisher' => 'Kompas',
                'published_at' => '2018-12-01',
                'isbn' => '9786024125189',
                'stock' => 4,
                'description' => 'Stoisisme untuk kehidupan modern.',
                'category' => 'Filsafat',
                'shelf_location' => 'C3-02',
                'loan_status' => 'available',
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
