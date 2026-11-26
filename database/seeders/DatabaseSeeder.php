<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            FlipPlaySeeder::class,
            // MemberSeeder::class, // data dummy starter Codelab perpustakaan (tidak dipakai FlipPlay)
        ]);
    }
}
