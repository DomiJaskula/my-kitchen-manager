<?php

namespace Database\Seeders;

use App\Models\Recipe;
use Illuminate\Database\Seeder;

class RecipeSeeder extends Seeder
{
    public function run(): void
    {
        $recipes = [
            [
                'name' => 'Spinach and Egg Skillet',
                'description' => 'A quick, savoury breakfast with tender spinach and soft eggs.',
                'category' => 'Breakfast',
                'ingredients' => ['eggs', 'spinach', 'milk', 'olive oil', 'black pepper'],
                'keywords' => ['quick', 'high protein', 'brunch'],
                'prep_time_minutes' => 5,
                'cook_time_minutes' => 12,
                'servings' => 2,
                'difficulty' => 'Easy',
                'recipe_type' => 'Vegetarian',
            ],
            [
                'name' => 'Apple Cinnamon Oats',
                'description' => 'Warm oats topped with fresh apple and a little cinnamon.',
                'category' => 'Breakfast',
                'ingredients' => ['apples', 'rolled oats', 'milk', 'cinnamon', 'honey'],
                'keywords' => ['quick', 'comfort food', 'vegetarian'],
                'prep_time_minutes' => 5,
                'cook_time_minutes' => 8,
                'servings' => 1,
                'difficulty' => 'Easy',
                'recipe_type' => 'Vegetarian',
            ],
            [
                'name' => 'Garden Omelette',
                'description' => 'A fluffy omelette filled with greens and a little cheese.',
                'category' => 'Breakfast',
                'ingredients' => ['eggs', 'spinach', 'cheddar', 'milk', 'butter'],
                'keywords' => ['quick', 'high protein', 'vegetarian'],
                'prep_time_minutes' => 7,
                'cook_time_minutes' => 8,
                'servings' => 1,
                'difficulty' => 'Easy',
                'recipe_type' => 'Vegetarian',
            ],
            [
                'name' => 'Chicken and Rice Bowl',
                'description' => 'Seasoned chicken with fluffy rice and a bright lemon dressing.',
                'category' => 'Lunch',
                'ingredients' => ['chicken breast', 'rice', 'lemon', 'cucumber', 'olive oil'],
                'keywords' => ['high protein', 'meal prep', 'gluten free'],
                'prep_time_minutes' => 10,
                'cook_time_minutes' => 25,
                'servings' => 2,
                'difficulty' => 'Easy',
                'recipe_type' => 'Chicken',
            ],
            [
                'name' => 'Spinach Ricotta Toast',
                'description' => 'Toasted bread with creamy ricotta, lemon, and wilted spinach.',
                'category' => 'Lunch',
                'ingredients' => ['bread', 'spinach', 'ricotta', 'lemon', 'olive oil'],
                'keywords' => ['quick', 'vegetarian', 'light'],
                'prep_time_minutes' => 5,
                'cook_time_minutes' => 8,
                'servings' => 2,
                'difficulty' => 'Easy',
                'recipe_type' => 'Vegetarian',
            ],
            [
                'name' => 'Tomato Basil Pasta',
                'description' => 'A simple pasta tossed with tomatoes, basil, and parmesan.',
                'category' => 'Dinner',
                'ingredients' => ['pasta', 'tomatoes', 'basil', 'garlic', 'parmesan'],
                'keywords' => ['quick', 'comfort food', 'vegetarian'],
                'prep_time_minutes' => 10,
                'cook_time_minutes' => 15,
                'servings' => 2,
                'difficulty' => 'Easy',
                'recipe_type' => 'Vegetarian',
            ],
            [
                'name' => 'Crispy Chicken Sandwich',
                'description' => 'Golden chicken breast with crisp lettuce on toasted bread.',
                'category' => 'Dinner',
                'ingredients' => ['chicken breast', 'bread', 'lettuce', 'mayonnaise', 'paprika'],
                'keywords' => ['high protein', 'family favourite'],
                'prep_time_minutes' => 12,
                'cook_time_minutes' => 18,
                'servings' => 2,
                'difficulty' => 'Medium',
                'recipe_type' => 'Chicken',
            ],
            [
                'name' => 'Hearty Lentil Soup',
                'description' => 'A cosy one-pot soup with lentils, carrots, and tomatoes.',
                'category' => 'Dinner',
                'ingredients' => ['lentils', 'carrots', 'onion', 'tomatoes', 'vegetable stock'],
                'keywords' => ['meal prep', 'comfort food', 'vegan'],
                'prep_time_minutes' => 12,
                'cook_time_minutes' => 35,
                'servings' => 4,
                'difficulty' => 'Easy',
                'recipe_type' => 'Vegan',
            ],
        ];

        foreach ($recipes as $recipe) {
            Recipe::firstOrCreate(
                ['name' => $recipe['name']],
                $recipe,
            );
        }
    }
}
