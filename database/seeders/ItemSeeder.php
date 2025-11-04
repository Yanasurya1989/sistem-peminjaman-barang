<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Item;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan kategori sudah ada
        $categories = [
            'Chromebook',
            'Charger',
            'Headset',
        ];

        foreach ($categories as $categoryName) {
            $category = Category::firstOrCreate(['name' => $categoryName]);

            // Tentukan prefix kode
            $prefix = match ($categoryName) {
                'Chromebook' => 'CH',
                'Charger' => 'CG',
                'Headset' => 'HS',
                default => 'BR',
            };

            // Tentukan nomor mulai (kalau data sudah ada)
            $lastItem = Item::where('category_id', $category->id)->orderBy('id', 'desc')->first();
            $start = $lastItem ? ((int) filter_var($lastItem->kode_barang, FILTER_SANITIZE_NUMBER_INT) + 1) : 1;

            // Loop buat 15 item
            for ($i = $start; $i <= 15; $i++) {
                Item::updateOrCreate(
                    ['kode_barang' => "{$prefix}-Kode {$i}"],
                    [
                        'nama_barang' => "{$categoryName} Kode-0" . str_pad($i, 2, '0', STR_PAD_LEFT),
                        'category_id' => $category->id,
                    ]
                );
            }
        }
    }
}
