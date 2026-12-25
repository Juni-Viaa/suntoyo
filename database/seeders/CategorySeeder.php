<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Elektronik', 'Peralatan Rumah', 'Aksesoris'] as $name) {
            Category::firstOrCreate(['name' => $name]);
        }
    }
}
