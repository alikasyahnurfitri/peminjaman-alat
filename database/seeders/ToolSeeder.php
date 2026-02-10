<?php
namespace Database\Seeders;

use App\Models\Category;
use App\Models\Tool;
use Illuminate\Database\Seeder;

class ToolSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Kategori Dulu
        $catElektronik = Category::create(['name' => 'Elektronik']);
        $catMekanik = Category::create(['name' => 'Mekanik']);

        // 2. Buat Data Alat
        Tool::create([
            'category_id' => $catElektronik->id,
            'name' => 'Laptop Asus ROG',
            'description' => 'Laptop gaming untuk keperluan desain',
            'stock' => 5,
            'image' => null, // Nanti bisa diupdate fitur upload
        ]);

        Tool::create([
            'category_id' => $catElektronik->id,
            'name' => 'Kamera Canon DSLR',
            'description' => 'Kamera untuk dokumentasi acara',
            'stock' => 2,
            'image' => null,
        ]);

        Tool::create([
            'category_id' => $catMekanik->id,
            'name' => 'Bor Listrik',
            'description' => 'Bor tangan impact drill',
            'stock' => 10,
            'image' => null,
        ]);
    }
}