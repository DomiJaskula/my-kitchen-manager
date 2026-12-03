<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 * @property string $description
 * @property string $category
 * @property array<int, string> $ingredients
 * @property array<int, string> $keywords
 * @property int $prep_time_minutes
 * @property int $cook_time_minutes
 * @property int $servings
 * @property string $difficulty
 * @property string $recipe_type
 * @property int|null $personal_rating
 * @property-read int $fridge_match_count
 * @property-read int $fridge_quantity_score
 * @property-read int $total_minutes
 * @property-read array<int, array{name: string, quantity: int}> $fridge_matches
 * @property-read array<int, string> $matching_ingredients
 */
class Recipe extends Model
{
    public const TYPES = [
        'Chicken',
        'Beef',
        'Pork',
        'Turkey',
        'Lamb',
        'Fish & seafood',
        'Vegetarian',
        'Vegan',
        'Other',
    ];

    protected $fillable = [
        'name',
        'description',
        'category',
        'ingredients',
        'keywords',
        'prep_time_minutes',
        'cook_time_minutes',
        'servings',
        'difficulty',
        'recipe_type',
        'personal_rating',
    ];

    protected function casts(): array
    {
        return [
            'ingredients' => 'array',
            'keywords' => 'array',
            'personal_rating' => 'integer',
        ];
    }
}
