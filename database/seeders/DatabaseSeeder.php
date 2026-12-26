<?php

namespace Database\Seeders;

use Database\Seeders\Person\CategorySeeder;
use Database\Seeders\Person\DocumentTypeSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            DocumentTypeSeeder::class,
        ]);

        $this->command->info('User table seeded!');
        $this->command->info('Category table seeded!');
        $this->command->info('Document Type table seeded!');
    }
}
