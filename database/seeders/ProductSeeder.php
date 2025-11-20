<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        Product::create([
            'name' => 'Getas Lumer Original',
            'price' => 15000,
            'description' => 'Getas lumer dengan rasa khas tradisional',
            'image_url' => 'getas_lumer_original.jpg',
            'status' => 'Tersedia'
        ]);

        Product::create([
            'name' => 'Getas Lumer Rasa Keju',
            'price' => 15000,
            'description' => 'Getas goreng rasa keju yang autentik',
            'image_url' => 'getas_lumer_keju.jpg',
            'status' => 'Tersedia'
        ]);

        Product::create([
            'name' => 'Getas Lumer Rasa Matcha',
            'price' => 15000,
            'description' => 'Getas goreng isi matcha lumer yang bikin nagih',
            'image_url' => 'getas_lumer_matcha.jpg',
            'status' => 'Tersedia'
        ]);

        Product::create([
            'name' => 'Getas Lumer Rasa Coklat',
            'price' => 15000,
            'description' => 'Getas goreng isi coklat lumer',
            'image_url' => 'getas_lumer_coklat.jpg',
            'status' => 'Tersedia'
        ]);
    }
}