<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Member;

class LibrarySeeder extends Seeder
{
    public function run()
    {
        Book::factory()->count(10)->create();
        Member::factory()->count(6)->create();
    }
}
