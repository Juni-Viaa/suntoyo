<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = json_decode(file_get_contents(database_path('data/items.json')), true);

        // UUID to integer category mapping
        $uuidToId = [
            '44444444-4444-4444-8444-444444444444' => 4, // Barcode Scanner
            '55555555-5555-5555-9555-555555555555' => 5, // Barcode Printer
            '66666666-6666-6666-6666-666666666666' => 6, // Receipt Printer
            '77777777-7777-7777-7777-777777777777' => 2, // POS Windows
            '88888888-8888-8888-8888-888888888888' => 1, // POS Android
            '99999999-9999-9999-9999-999999999999' => 3, // Kiosk
            'aaaaaaaa-aaaa-aaaa-aaaa-aaaaaaaaaaaa' => 7, // Mobile Computer
        ];

        foreach ($items as $item) {
            $categoryId = $uuidToId[$item['category_id']] ?? null;
            if (!$categoryId) {
                continue;
            }

            $specHtml = $this->buildSpecificationHtml($item['specification'] ?? []);

            Item::updateOrCreate(
                ['name' => $item['name']],
                [
                    'category_id' => $categoryId,
                    'brand' => $item['brand'],
                    'type' => $item['type'],
                    'description' => $item['description'] ?? null,
                    'specification' => $specHtml,
                    'image_path' => str_replace('/storage/', '', $item['image_path'] ?? ''),
                    'is_active' => $item['is_active'] ?? true,
                ]
            );
        }
    }

    private function buildSpecificationHtml(array $spec): string
    {
        if (empty($spec)) {
            return '';
        }

        $rows = '';
        foreach ($spec as $key => $value) {
            $label = ucwords(str_replace('_', ' ', $key));
            $displayValue = is_array($value) ? implode(', ', $value) : $value;
            if ($displayValue === null || $displayValue === '') {
                continue;
            }
            $rows .= "<tr><td><strong>{$label}</strong></td><td>{$displayValue}</td></tr>";
        }

        return $rows ? "<table style=\"width:100%;border-collapse:collapse\">{$rows}</table>" : '';
    }
}
