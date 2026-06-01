<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // ==========================================
        // 1. BUAT KATEGORI
        // ==========================================
        $catChicken = Category::create(['name' => 'Chicken Grilled']);
        $catRiceBowl = Category::create(['name' => 'Rice Bowl']);
        $catSalad = Category::create(['name' => 'Fresh Salad']);
        $catMainDish = Category::create(['name' => 'Main Dish']);
        $catSide = Category::create(['name' => 'Healthy Side']);
        $catMinuman = Category::create(['name' => 'Minuman']);

        // ==========================================
        // 2. CHICKEN GRILLED (Dengan Varian Gramasi)
        // ==========================================
        $chickenGrilled = Product::create([
            'category_id' => $catChicken->id,
            'name' => 'Chicken Grilled (High Protein)',
            'description' => 'Ayam bakar sehat tinggi protein',
            'base_price' => 0, 
            'protein_amount' => 0
        ]);
        
        ProductVariant::create(['product_id' => $chickenGrilled->id, 'variant_name' => '100g', 'price_adjustment' => 20000, 'additional_protein' => 20]);
        ProductVariant::create(['product_id' => $chickenGrilled->id, 'variant_name' => '150g', 'price_adjustment' => 30000, 'additional_protein' => 30]);
        ProductVariant::create(['product_id' => $chickenGrilled->id, 'variant_name' => '200g', 'price_adjustment' => 40000, 'additional_protein' => 40]);

        // ==========================================
        // 3. RICE BOWL (Harga Tetap)
        // ==========================================
        $riceBowls = ['Ayam Sambal Bawang', 'Ayam Kecap Manis', 'Ayam Kemangi'];
        foreach ($riceBowls as $bowl) {
            Product::create([
                'category_id' => $catRiceBowl->id,
                'name' => $bowl,
                'base_price' => 18000,
            ]);
        }

        // ==========================================
        // 4. FRESH SALAD (Dengan Add-ons)
        // ==========================================
        $freshSalad = Product::create([
            'category_id' => $catSalad->id,
            'name' => 'Fresh Salad',
            'description' => 'Low Calorie Fresh',
            'base_price' => 10000,
        ]);
        
        ProductVariant::create(['product_id' => $freshSalad->id, 'variant_name' => 'Tambahan Telur', 'price_adjustment' => 3000]);
        ProductVariant::create(['product_id' => $freshSalad->id, 'variant_name' => 'Tambahan Ayam', 'price_adjustment' => 5000]);

        // ==========================================
        // 5. MAIN DISH (Chicken Series & Beef/Fish)
        // ==========================================
        $mainDishes = [
            // Chicken Series
            ['name' => 'Ayam Saus Mentega', 'price' => 20000],
            ['name' => 'Ayam Asam Manis', 'price' => 20000],
            ['name' => 'Ayam Suwir Kemangi', 'price' => 20000],
            ['name' => 'Ayam Cabe Bawang', 'price' => 20000],
            ['name' => 'Ayam Cincang Kecap', 'price' => 20000],
            ['name' => 'Chicken Broccoli', 'price' => 20000],
            ['name' => 'Sup Ayam Kampung', 'price' => 25000],
            // Beef & Fish
            ['name' => 'Beef Broccoli', 'price' => 35000],
            ['name' => 'Fish Grilled (Tuna/Nila/Patin)', 'price' => 25000],
            ['name' => 'Steam Ikan Laut', 'price' => 25000],
            ['name' => 'Steam Ikan Nila', 'price' => 35000],
            ['name' => 'Udang Sambal', 'price' => 25000],
        ];

        foreach ($mainDishes as $dish) {
            Product::create([
                'category_id' => $catMainDish->id,
                'name' => $dish['name'],
                'base_price' => $dish['price'],
            ]);
        }

        // ==========================================
        // 6. HEALTHY SIDE
        // ==========================================
        $sides = [
            ['name' => 'Pakcoy Saus Tiram', 'price' => 15000],
            ['name' => 'Capcay', 'price' => 15000],
            ['name' => 'Omelet', 'price' => 12000],
        ];

        foreach ($sides as $side) {
            Product::create([
                'category_id' => $catSide->id,
                'name' => $side['name'],
                'base_price' => $side['price'],
            ]);
        }

        // ==========================================
        // 7. MINUMAN (Dengan Add-on Madu untuk Rempah)
        // ==========================================
        $minumanRempah = ['Telang', 'Rosela', 'Serai Jahe', 'Kunyit Asam', 'Beras Kencur'];
        
        foreach ($minumanRempah as $rempah) {
            $drink = Product::create([
                'category_id' => $catMinuman->id,
                'name' => $rempah,
                'description' => 'Minuman Rempah',
                'base_price' => 10000,
            ]);
            
            // Tambahan madu khusus minuman rempah
            ProductVariant::create([
                'product_id' => $drink->id, 
                'variant_name' => 'Tambahan Madu', 
                'price_adjustment' => 2000
            ]);
        }

        // Other Drinks
        Product::create(['category_id' => $catMinuman->id, 'name' => 'Infus Water', 'base_price' => 10000]);
        Product::create(['category_id' => $catMinuman->id, 'name' => 'Jus Buah', 'base_price' => 10000]);
    }
}