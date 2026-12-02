<?php

namespace Database\Seeders;

use App\Models\FridgeItem;
use Illuminate\Database\Seeder;

class FridgeItemSeeder extends Seeder
{
    /**
     * Seed basic fridge inventory.
     */
    public function run(): void
    {
        $items = [
            ['name' => 'Milk', 'category' => 'Dairy', 'quantity' => 1, 'expiration_date' => now()->addDays(7)->toDateString()],
            ['name' => 'Eggs', 'category' => 'Dairy', 'quantity' => 12, 'expiration_date' => now()->addDays(21)->toDateString()],
            ['name' => 'Apples', 'category' => 'Fruit', 'quantity' => 6, 'expiration_date' => now()->addDays(14)->toDateString()],
            ['name' => 'Spinach', 'category' => 'Vegetables', 'quantity' => 1, 'expiration_date' => now()->addDays(4)->toDateString()],
            ['name' => 'Chicken breast', 'category' => 'Meat', 'quantity' => 2, 'expiration_date' => now()->addDays(3)->toDateString()],
            ['name' => 'Bread', 'category' => 'Bakery', 'quantity' => 1, 'expiration_date' => now()->addDays(5)->toDateString()],
        ];

        foreach ($items as $item) {
            FridgeItem::firstOrCreate(
                ['name' => $item['name']],
                $item,
            );
        }
    }
}
