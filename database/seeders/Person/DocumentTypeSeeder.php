<?php

namespace Database\Seeders\Person;

use App\Models\Person\DocumentType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DocumentTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DocumentType::factory()->create([
            'id' => 1,
            'name' => 'CPF',
        ]);
        DocumentType::factory()->create([
            'id' => 2,
            'name' => 'CNPJ',
        ]);
    }
}
