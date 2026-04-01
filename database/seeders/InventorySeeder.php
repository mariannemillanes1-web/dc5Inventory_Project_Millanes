<?php

namespace Database\Seeders;

use App\Models\Inventory;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();
        $locations = [
            'Warehouse A - Tagbilaran City',
            'Warehouse B - Panglao',
            'Warehouse C - Dauis',
            'Warehouse D - Baclayon',
            'Warehouse E - Loboc',
            'Warehouse F - Carmen',
            'Warehouse G - Bilar',
            'Warehouse H - Dimiao',
            'Warehouse I - Jagna',
            'Warehouse J - Valencia',
            'Warehouse K - Alburquerque',
            'Warehouse L - Antequera',
            'Warehouse M - Balilihan',
            'Warehouse N - Catigbian',
            'Warehouse O - Clarin',
            'Warehouse P - Corella',
            'Warehouse Q - Cortes',
            'Warehouse R - Garcia Hernandez',
            'Warehouse S - Inabanga',
            'Warehouse T - Lila',
            'Warehouse U - Loay',
            'Warehouse V - Maribojoc',
            'Warehouse W - Pangangan Island',
            'Warehouse X - Pilar',
            'Warehouse Y - Sagbayan',
            'Warehouse Z - San Isidro',
            'Warehouse AA - Sevilla',
            'Warehouse AB - Sierra Bullones',
            'Warehouse AC - Sikatuna',
            'Warehouse AD - Talibon',
            'Warehouse AE - Trinidad',
            'Warehouse AF - Tubigon',
            'Warehouse AG - Ubay'
        ];

        foreach ($products as $index => $product) {
            Inventory::create([
                'quantity' => rand(5, 50),
                'location' => $locations[$index % count($locations)],
                'min_stock' => 5,
                'max_stock' => 30,
                'product_id' => $product->id
            ]);
        }
    }
}
