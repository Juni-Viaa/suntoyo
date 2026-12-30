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
            $existing = Item::where('name', $item['name'])->first();
            if (!$existing) {
                continue;
            }

            $specHtml = $this->buildSpecificationHtml($item['specification'] ?? []);
            if ($specHtml === '') {
                continue;
            }

            $existing->update([
                'specification' => $specHtml,
            ]);
        }
    }

    private function buildSpecificationHtml(array $spec): string
    {
        if (empty($spec)) {
            return '';
        }

        $listItems = '';
        foreach ($spec as $key => $value) {
            if (is_array($value)) {
                foreach ($value as $entry) {
                    if ($entry === null || $entry === '') {
                        continue;
                    }
                    $label = e(ucwords(str_replace('_', ' ', (string) $entry)));
                    $listItems .= "<li>{$label}</li>";
                }
                continue;
            }

            if ($value === null || $value === '') {
                continue;
            }
            $label = e(ucwords(str_replace('_', ' ', (string) $key)));
            $displayValue = e((string) $value);
            $listItems .= "<li><strong>{$label}:</strong> {$displayValue}</li>";
        }

        return $listItems ? "<ul>{$listItems}</ul>" : '';
    }
}
