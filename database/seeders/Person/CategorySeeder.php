<?php

namespace Database\Seeders\Person;

use App\Models\Person\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::factory()->create([
            'id' => 1,
            'name' => 'Cliente',
        ]);
        Category::factory()->create([
            'id' => 2,
            'name' => 'Funcionário',
        ]);
    }
}
