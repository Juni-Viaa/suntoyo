<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'POS Android',
            'POS Windows',
            'Kiosk',
            'Barcode Scanner',
            'Barcode Printer',
            'Receipt Printer',
            'Mobile Computer',
        ] as $name) {
            Category::firstOrCreate(['name' => $name]);
        }
    }
}
