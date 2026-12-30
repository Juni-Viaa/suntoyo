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

        foreach ($items as $item) {
            $category = Category::where('id', $item['category_id'])->first();
            if (!$category) {
                continue;
            }

            $specHtml = $this->buildSpecificationHtml($item['specification'] ?? []);

            Item::updateOrCreate(
                ['name' => $item['name']],
                [
                    'category_id' => $item['category_id'],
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
