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
            ['name' => 'Milk', 'category' => 'Dairy', 'quantity' => 1],
            ['name' => 'Eggs', 'category' => 'Dairy', 'quantity' => 12],
            ['name' => 'Apples', 'category' => 'Fruit', 'quantity' => 6],
            ['name' => 'Spinach', 'category' => 'Vegetables', 'quantity' => 1],
            ['name' => 'Chicken breast', 'category' => 'Meat', 'quantity' => 2],
            ['name' => 'Bread', 'category' => 'Bakery', 'quantity' => 1],
        ];

        foreach ($items as $item) {
            FridgeItem::firstOrCreate(
                ['name' => $item['name']],
                $item,
            );
        }
    }
}
