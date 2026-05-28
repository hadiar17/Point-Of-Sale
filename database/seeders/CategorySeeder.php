<?php
namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Kopi', 'icon' => '☕', 'sort_order' => 1],
            ['name' => 'Non-Kopi', 'icon' => '🥤', 'sort_order' => 2],
            ['name' => 'Makanan Berat', 'icon' => '🍽️', 'sort_order' => 3],
            ['name' => 'Snack', 'icon' => '🍟', 'sort_order' => 4],
            ['name' => 'Dessert', 'icon' => '🍰', 'sort_order' => 5],
        ];

        foreach ($categories as $cat) {
            \App\Models\Category::create([
                'name'       => $cat['name'],
                'slug'       => Str::slug($cat['name']),
                'icon'       => $cat['icon'],
                'sort_order' => $cat['sort_order'],
                'is_active'  => true,
            ]);
        }
    }
}