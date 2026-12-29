<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        foreach (self::items() as $item) {
            $item['specification'] = self::specificationToHtml($item['specification']);
            Item::firstOrCreate(['name' => $item['name']], $item);
        }
    }

    public static function items(): array
    {
        return [
            [
                'category_id' => 4, // Barcode Scanner
                'name' => 'DS2278',
                'brand' => 'Zebra',
                'type' => 'Barcode Scanner',
                'description' => 'Scanner barcode 1D dan 2D wireless dengan cradle dan auto-sense.',
                'specification' => [
                    'features' => ['barcode_1d_2d', 'wireless', 'cradle', 'auto_sense', 'battery_rechargeable'],
                ],
                'image_path' => '/storage/items/ds2278.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => 4, // Barcode Scanner
                'name' => 'MSC 10',
                'brand' => 'S-Logic',
                'type' => 'Barcode Scanner',
                'description' => 'Scanner barcode 1D dan 2D dengan koneksi USB dan Bluetooth.',
                'specification' => [
                    'features' => ['barcode_1d_2d', 'USB', 'Bluetooth', 'manual_scan'],
                ],
                'image_path' => '/storage/items/msc-10.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => 4, // Barcode Scanner
                'name' => 'L8',
                'brand' => 'S-Logic',
                'type' => 'Barcode Scanner',
                'description' => 'Scanner barcode 1D dan 2D wireless.',
                'specification' => [
                    'features' => ['barcode_1d_2d', 'wireless', 'manual_scan'],
                ],
                'image_path' => '/storage/items/l8.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => 4, // Barcode Scanner
                'name' => 'QD2590',
                'brand' => 'Datalogic',
                'type' => 'Barcode Scanner',
                'description' => 'Scanner barcode 1D dan 2D dengan antarmuka USB Type-C, USB HID/COM dan RS-232.',
                'specification' => [
                    'features' => ['barcode_1d_2d', 'USB_Type_C', 'USB_HID_COM', 'RS232', 'auto_scan', '1MP', '1280x800'],
                ],
                'image_path' => '/storage/items/qd2590.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => 4, // Barcode Scanner
                'name' => 'N130BT',
                'brand' => 'HPRT',
                'type' => 'Barcode Scanner',
                'description' => 'Scanner barcode 1D dan 2D dengan koneksi USB dan wireless.',
                'specification' => [
                    'features' => ['barcode_1d_2d', 'USB', 'wireless', 'auto_scan', '640x480'],
                ],
                'image_path' => '/storage/items/n130bt.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => 4, // Barcode Scanner
                'name' => '7190G',
                'brand' => 'Honeywell',
                'type' => 'Barcode Scanner',
                'description' => 'Scanner barcode 1D dan 2D dengan antarmuka USB.',
                'specification' => [
                    'features' => ['barcode_1d_2d', 'USB', 'auto_scan', '640x480'],
                ],
                'image_path' => '/storage/items/7190g.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => 4, // Barcode Scanner
                'name' => 'HF680',
                'brand' => 'Honeywell',
                'type' => 'Barcode Scanner',
                'description' => 'Scanner barcode 1D dan 2D dengan antarmuka USB.',
                'specification' => [
                    'features' => ['barcode_1d_2d', 'USB', 'auto_scan', '1280x800'],
                ],
                'image_path' => '/storage/items/hf680.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => 4, // Barcode Scanner
                'name' => 'DS9308',
                'brand' => 'Zebra',
                'type' => 'Barcode Scanner',
                'description' => 'Scanner barcode 1D dan 2D dengan antarmuka USB.',
                'specification' => [
                    'features' => ['barcode_1d_2d', 'USB', 'auto_scan', '1280x800'],
                ],
                'image_path' => '/storage/items/ds9308.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => 4, // Barcode Scanner
                'name' => '2D-0Y55',
                'brand' => 'S-Logic',
                'type' => 'Barcode Scanner',
                'description' => 'Scanner barcode 1D dan 2D dengan dukungan pemindaian kode layar.',
                'specification' => [
                    'features' => ['barcode_1d_2d', 'USB', 'auto_scan', 'screen_scanning'],
                ],
                'image_path' => '/storage/items/2d-0y55.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => 5, // Barcode Printer
                'name' => 'PD45S',
                'brand' => 'Honeywell',
                'type' => 'Industrial Barcode Printer',
                'description' => 'Printer barcode Direct Thermal dan Thermal Transfer dengan layar sentuh LCD 3.5 inci.',
                'specification' => [
                    'print_method' => 'Direct & Transfer Thermal',
                    'display' => 'Touch LCD 3.5 inch',
                    'resolution' => '203 dpi',
                    'compatibility' => ['Windows'],
                    'label_width' => '25.4–110 mm',
                    'interface' => ['USB', 'LAN'],
                ],
                'image_path' => '/storage/items/pd45s.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => 5, // Barcode Printer
                'name' => 'PM45',
                'brand' => 'Honeywell',
                'type' => 'Industrial Barcode Printer',
                'description' => 'Printer barcode Direct Thermal dan Thermal Transfer dengan layar sentuh LCD 3.5 inci.',
                'specification' => [
                    'print_method' => 'Direct & Transfer Thermal',
                    'display' => 'Touch LCD 3.5 inch',
                    'resolution' => '203 dpi',
                    'compatibility' => ['Windows'],
                    'label_width' => '25.4–110 mm',
                    'interface' => ['USB', 'LAN'],
                ],
                'image_path' => '/storage/items/pm45.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => 6, // Receipt Printer
                'name' => 'SLPT-7650D',
                'brand' => 'S-Logic',
                'type' => 'Dot Matrix Receipt Printer',
                'description' => 'Printer dot matrix untuk kertas struk 76 mm.',
                'specification' => [
                    'technology' => 'Dot Matrix',
                    'compatibility' => ['Windows'],
                    'interface' => ['USB', 'Serial'],
                    'paper_width' => '76 mm',
                ],
                'image_path' => '/storage/items/slpt-7650d.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => 6, // Receipt Printer
                'name' => 'SMT-P58D',
                'brand' => 'S-Logic',
                'type' => 'Thermal Receipt Printer',
                'description' => 'Printer thermal 58 mm dengan koneksi USB dan Bluetooth.',
                'specification' => [
                    'technology' => 'Direct Thermal',
                    'compatibility' => ['Android', 'Windows'],
                    'interface' => ['USB', 'Bluetooth'],
                    'paper_width' => '58 mm',
                ],
                'image_path' => '/storage/items/smt-p58d.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => 6, // Receipt Printer
                'name' => 'TP-805L',
                'brand' => 'HPRT',
                'type' => 'Thermal Receipt Printer',
                'description' => 'Printer thermal 80 mm dengan auto cutter.',
                'specification' => [
                    'technology' => 'Thermal',
                    'compatibility' => ['Windows'],
                    'interface' => ['USB', 'Serial', 'Ethernet'],
                    'paper_width' => '80 mm',
                    'auto_cutter' => true,
                ],
                'image_path' => '/storage/items/tp-805l.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => 6, // Receipt Printer
                'name' => 'SL-PT 83U',
                'brand' => 'S-Logic',
                'type' => 'Thermal Receipt Printer',
                'description' => 'Printer direct line thermal dengan auto cutter.',
                'specification' => [
                    'technology' => 'Direct Line Thermal',
                    'resolution' => '203 dpi',
                    'compatibility' => ['Windows', 'Linux', 'Mac', 'Android'],
                    'label_width' => '79.5 mm',
                    'interface' => ['USB'],
                    'auto_cutter' => true,
                ],
                'image_path' => '/storage/items/sl-pt-83u.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => 6, // Receipt Printer
                'name' => 'SL-PT 83UL',
                'brand' => 'S-Logic',
                'type' => 'Thermal Receipt Printer',
                'description' => 'Printer direct line thermal dengan koneksi USB dan LAN.',
                'specification' => [
                    'technology' => 'Direct Line Thermal',
                    'resolution' => '203 dpi',
                    'compatibility' => ['Windows', 'Linux', 'Mac', 'Android'],
                    'label_width' => '79.5 mm',
                    'interface' => ['USB', 'LAN'],
                    'auto_cutter' => true,
                ],
                'image_path' => '/storage/items/sl-pt-83ul.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => 6, // Receipt Printer
                'name' => 'SL-PT 83ULB',
                'brand' => 'S-Logic',
                'type' => 'Thermal Receipt Printer',
                'description' => 'Printer direct line thermal dengan koneksi USB, LAN dan Bluetooth.',
                'specification' => [
                    'technology' => 'Direct Line Thermal',
                    'resolution' => '203 dpi',
                    'compatibility' => ['Windows', 'Linux', 'Mac', 'Android'],
                    'label_width' => '79.5 mm',
                    'interface' => ['USB', 'LAN', 'Bluetooth'],
                    'auto_cutter' => true,
                ],
                'image_path' => '/storage/items/sl-pt-83ulb.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => 2, // POS Windows
                'name' => 'POS Q2T',
                'brand' => 'S-Logic',
                'type' => 'POS Windows',
                'description' => 'POS Windows S-Logic dengan layar operator 15.6 inci dan customer display 13.3 inci.',
                'specification' => [
                    'operator_display' => '15.6 inch capacitive touch',
                    'customer_display' => '13.3 inch TFT-LED',
                    'os' => 'Windows',
                    'cpu' => 'Core i5',
                    'ram' => '4GB',
                    'storage' => '256GB',
                    'optional' => 'single side',
                ],
                'image_path' => '/storage/items/pos-q2t.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => 2, // POS Windows
                'name' => 'GM10',
                'brand' => 'S-Logic',
                'type' => 'POS Windows',
                'description' => 'POS Windows S-Logic dengan layar operator 15.6 inci dan customer display 11.6 inci.',
                'specification' => [
                    'operator_display' => '15.6 inch capacitive touch',
                    'customer_display' => '11.6 inch TFT-LED',
                    'os' => 'Windows',
                    'cpu' => 'Core i5',
                    'ram' => '4GB',
                    'storage' => '256GB',
                ],
                'image_path' => '/storage/items/gm10.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => 2, // POS Windows
                'name' => 'KDS W9',
                'brand' => 'S-Logic',
                'type' => 'POS Windows',
                'description' => 'Kitchen Display System S-Logic dengan layar sentuh 15.6 inci.',
                'specification' => [
                    'display' => '15.6 inch capacitive touch',
                    'os' => 'Windows',
                    'cpu' => 'Core i5',
                    'ram' => '8GB',
                    'storage' => '256GB',
                    'features' => ['dual speaker', 'VESA mount', 'tilt swivel bracket'],
                ],
                'image_path' => '/storage/items/kds-w9.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => 2, // POS Windows
                'name' => 'X10',
                'brand' => 'S-Logic',
                'type' => 'POS Windows',
                'description' => 'POS Windows S-Logic dengan layar operator 15 inci dan customer display VFD 220.',
                'specification' => [
                    'operator_display' => '15 inch capacitive touch',
                    'customer_display' => 'VFD 220',
                    'os' => 'Windows',
                    'printer' => 'Thermal 80 mm',
                ],
                'image_path' => '/storage/items/x10.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => 1, // POS Android
                'name' => 'C9RK',
                'brand' => 'S-Logic',
                'type' => 'Android POS Terminal',
                'description' => 'POS Android S-Logic dengan layar 15.6 inci dan 10.1 inci.',
                'specification' => [
                    'os' => 'Android 13',
                    'ram' => '4GB',
                    'storage' => '64GB UFS',
                    'display' => ['15.6 inch', '10.1 inch'],
                    'interfaces' => ['4 USB', 'RJ11 RS232', 'RJ12', 'RJ45', 'DC Port', 'Type-C'],
                    'connectivity' => ['WiFi', 'Bluetooth', 'Ethernet'],
                ],
                'image_path' => '/storage/items/c9rk.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => 1, // POS Android
                'name' => 'C8QCM',
                'brand' => 'S-Logic',
                'type' => 'Android POS Terminal',
                'description' => 'POS Android S-Logic dengan layar utama 15.6 inci dan layar kedua 10 inci.',
                'specification' => [
                    'os' => 'Android 13',
                    'ram' => '4GB',
                    'storage' => '64GB',
                    'display' => ['15.6 inch', '10 inch'],
                    'interfaces' => ['4 USB', 'Micro USB', 'RJ11', 'RJ12', 'RJ45', 'DC Port', 'Type-C'],
                    'connectivity' => ['WiFi', 'Bluetooth'],
                ],
                'image_path' => '/storage/items/c8qcm.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => 1, // POS Android
                'name' => 'C11B',
                'brand' => 'S-Logic',
                'type' => 'Android POS Terminal',
                'description' => 'POS Android S-Logic dengan layar utama 10 inci dan customer display 4 inci.',
                'specification' => [
                    'os' => 'Android 13',
                    'ram' => '4GB',
                    'storage' => '64GB',
                    'display' => ['10 inch', '4 inch'],
                    'interfaces' => ['2 USB Type-A', 'USB Type-C', 'RJ11', 'RJ12', 'RJ45', 'Audio Jack'],
                    'connectivity' => ['WiFi', 'Bluetooth', 'Ethernet'],
                ],
                'image_path' => '/storage/items/c11b.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => 1, // POS Android
                'name' => 'G83',
                'brand' => 'S-Logic',
                'type' => 'Android POS Terminal',
                'description' => 'POS Android S-Logic dengan layar utama 15.6 inci Full HD.',
                'specification' => [
                    'os' => 'Android 13',
                    'ram' => '4GB',
                    'storage' => '64GB',
                    'display' => '15.6 inch 1920x1080',
                    'interfaces' => ['4 USB', 'Micro USB', 'RJ11', 'RJ12', 'RJ45', 'Audio Jack'],
                    'connectivity' => ['WiFi', 'Bluetooth', 'Ethernet'],
                ],
                'image_path' => '/storage/items/g83.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => 1, // POS Android
                'name' => 'C11',
                'brand' => 'S-Logic',
                'type' => 'Android POS Terminal',
                'description' => 'POS Android S-Logic dengan layar utama 10 inci.',
                'specification' => [
                    'os' => 'Android 13',
                    'ram' => '4GB',
                    'storage' => '64GB',
                    'display' => '10 inch',
                    'interfaces' => ['2 USB Type-A', 'USB Type-C', 'RJ11', 'RJ12', 'RJ45', 'Audio Jack'],
                    'connectivity' => ['WiFi', 'Bluetooth', 'Ethernet'],
                ],
                'image_path' => '/storage/items/c11.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => 1, // POS Android
                'name' => 'C12',
                'brand' => 'S-Logic',
                'type' => 'Android POS Terminal',
                'description' => 'POS Android S-Logic dengan layar utama 10 inci.',
                'specification' => [
                    'os' => 'Android 13',
                    'ram' => '4GB',
                    'storage' => '64GB',
                    'display' => '10 inch',
                    'interfaces' => ['2 USB Type-A', 'USB Type-C', 'RJ11', 'RJ12', 'RJ45', 'Audio Jack'],
                    'connectivity' => ['WiFi', 'Bluetooth', 'Ethernet'],
                ],
                'image_path' => '/storage/items/c12.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => 7, // Mobile Computer
                'name' => 'EDA 52',
                'brand' => 'Honeywell',
                'type' => 'Mobile Computer',
                'description' => 'Mobile computer layar 5 inci untuk operasional retail dan inventaris.',
                'specification' => [
                    'display' => '5 inch',
                    'os' => 'Android 11',
                    'connectivity' => ['NFC', 'GPS', 'WiFi'],
                    'camera' => '13MP',
                    'bluetooth' => '5.1',
                    'ram' => '4GB',
                    'storage' => '64GB',
                ],
                'image_path' => '/storage/items/eda-52.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => 7, // Mobile Computer
                'name' => 'TC22',
                'brand' => 'Zebra',
                'type' => 'Mobile Computer',
                'description' => 'Mobile computer layar 6 inci dengan Wi-Fi 6 dan NFC.',
                'specification' => [
                    'display' => '6 inch',
                    'os' => 'Android 13',
                    'connectivity' => ['WiFi 6', 'NFC', 'USB Type-C'],
                    'bluetooth' => '5.2',
                    'ram' => '6GB',
                    'storage' => '64GB',
                    'camera' => '16MP rear, 5MP front',
                ],
                'image_path' => '/storage/items/tc22.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => 1, // POS Android
                'name' => 'C50',
                'brand' => 'S-Logic',
                'type' => 'Android POS Terminal',
                'description' => 'POS Android dengan kamera 3D depth sensing dan printer thermal 58 mm.',
                'specification' => [
                    'os' => 'Android 12',
                    'ram' => '8GB',
                    'storage' => '64GB UFS',
                    'display' => '15.6 inch',
                    'camera' => '3D Depth Sensing',
                    'interfaces' => ['4 USB', '1 Micro USB', '1 RJ45'],
                    'connectivity' => ['WiFi', 'Bluetooth', 'Ethernet'],
                    'printer' => 'Thermal 58 mm',
                ],
                'image_path' => '/storage/items/c50.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => 1, // POS Android
                'name' => 'M10',
                'brand' => 'S-Logic',
                'type' => 'Android POS Terminal',
                'description' => 'POS Android dengan layar utama 10 inci, layar kedua 4 inci dan printer thermal 80 mm.',
                'specification' => [
                    'display' => ['10 inch', '4 inch'],
                    'os' => 'Android 13',
                    'printer' => 'Thermal 80 mm',
                    'ram' => '4GB',
                    'storage' => '64GB',
                ],
                'image_path' => '/storage/items/m10.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => 1, // POS Android
                'name' => 'V9',
                'brand' => 'S-Logic',
                'type' => 'Android POS Terminal',
                'description' => 'Layar operator POS Android 15.6 inci tanpa customer display.',
                'specification' => [
                    'operator_display' => '15.6 inch capacitive touch',
                    'customer_display' => null,
                    'os' => 'Android 11',
                    'ram' => '4GB',
                    'storage' => '32GB',
                ],
                'image_path' => '/storage/items/v9.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => 3, // Kiosk
                'name' => 'KIOS-K K20',
                'brand' => 'S-Logic',
                'type' => 'Self-Service Kiosk',
                'description' => 'Kiosk self-service layar 27 inci dengan printer thermal dan dukungan barcode scanner.',
                'specification' => [
                    'display' => '27 inch 1080x1920',
                    'ram' => '8GB',
                    'storage' => '64GB',
                    'os' => 'Android 12',
                    'processor' => 'Octa-Core 2.4GHz',
                    'printer' => '80mm auto cutter',
                    'connectivity' => ['WiFi', 'Bluetooth', 'Ethernet'],
                    'scanner' => '1D/2D',
                    'camera' => 'Dual-Lens',
                ],
                'image_path' => '/storage/items/kios-k-k20.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => 3, // Kiosk
                'name' => 'KIOS-K K10',
                'brand' => 'S-Logic',
                'type' => 'Self-Service Kiosk',
                'description' => 'Kiosk self-service layar 15.6 inci dengan printer thermal 80 mm dan barcode scanner.',
                'specification' => [
                    'display' => '15.6 inch 1080x1920',
                    'ram' => '4GB',
                    'storage' => '64GB',
                    'os' => 'Android 13',
                    'processor' => 'Xeca-Core 1.8GHz',
                    'printer' => '80mm auto cutter',
                    'connectivity' => ['WiFi', 'Bluetooth', 'Ethernet'],
                    'scanner' => '1D/2D',
                    'camera' => 'Dual-Lens',
                ],
                'image_path' => '/storage/items/kios-k-k10.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => 3, // Kiosk
                'name' => 'KIOS-K K8',
                'brand' => 'S-Logic',
                'type' => 'Self-Service Kiosk',
                'description' => 'Kiosk self-service layar 21.5 inci dengan printer thermal 80 mm.',
                'specification' => [
                    'display' => '21.5 inch 1080x1920',
                    'ram' => '4GB',
                    'storage' => '64GB',
                    'os' => 'Android 14',
                    'processor' => 'Xeca-Core 2.2GHz',
                    'printer' => '80mm auto cutter',
                    'connectivity' => ['WiFi', 'Bluetooth', 'Ethernet'],
                    'camera' => 'Single-Lens',
                ],
                'image_path' => '/storage/items/kios-k-k8.jpg',
                'is_active' => true,
            ],
        ];
    }

    public static function specificationToHtml(array $specification): string
    {
        $lines = [];

        foreach ($specification as $key => $value) {
            if ($value === null) {
                continue;
            }

            $label = e(self::titleCase((string) $key));

            if (is_array($value)) {
                $items = implode('', array_map(
                    fn ($v) => '<li>' . e(self::titleCase((string) $v)) . '</li>',
                    $value
                ));
                $lines[] = "<li><strong>{$label}:</strong><ul>{$items}</ul></li>";
            } else {
                $display = is_bool($value)
                    ? ($value ? 'Ya' : 'Tidak')
                    : self::humanize((string) $value);
                $lines[] = "<li><strong>{$label}:</strong> " . e($display) . '</li>';
            }
        }

        return '<ul>' . implode("\n", $lines) . '</ul>';
    }

    private static function humanize(string $value): string
    {
        return str_contains($value, '_') ? self::titleCase($value) : $value;
    }

    private static function titleCase(string $value): string
    {
        $value = ucwords(str_replace('_', ' ', $value));

        return preg_replace_callback('/\b(\d+)([a-z])\b/', fn ($m) => $m[1].strtoupper($m[2]), $value);
    }
}
