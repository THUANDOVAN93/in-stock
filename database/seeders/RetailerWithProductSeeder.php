<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Retailer;
use App\Models\Stock;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RetailerWithProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $switch = Product::create(['name' => 'Nitendo Switch']);

        $bestBuy = Retailer::create(['name' => 'Best Buy']);

        $switch->inStock();

        $bestBuy->addStock($switch, new Stock([
            'price' => 10000,
            'url' => 'https://www.nitendo.com/',
            'sku' => 'nitendo',
            'in_stock' => false
        ]));
    }
}
