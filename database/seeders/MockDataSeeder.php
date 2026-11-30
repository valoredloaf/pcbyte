<?php

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\Product;
use Illuminate\Database\Seeder;

class MockDataSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([['Tier 1 - 30 mbps', 800], ['Tier 2 - 50 mbps', 1000], ['Tier 3 - 100 mbps', 1500]] as [$name, $price]) {
            Plan::updateOrCreate(['name' => $name], ['price' => $price]);
        }
        $products = [
            ['Sample Inkjet Printer', 'Printer', 4500],
            ['Sample Laser Printer', 'Printer', 7800],
            ['Sample WiFi Router', 'Networking', 1500],
            ['Sample SSD 500GB', 'Storage', 2500],
            ['Sample RAM 8GB', 'Memory', 1500],
            ['Sample Keyboard', 'Accessories', 450],
        ];
        foreach ($products as [$name, $category, $price]) {
            Product::updateOrCreate(['productName' => $name], ['category' => $category, 'sellingPrice' => $price]);
        }
    }
}