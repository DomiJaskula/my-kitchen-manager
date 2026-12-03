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
 * @property bool $is_vegetarian
 * @property int|null $personal_rating
 * @property-read int $fridge_match_count
 * @property-read int $total_minutes
 * @property-read array<int, string> $matching_ingredients
 */
class Recipe extends Model
{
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
        'is_vegetarian',
        'personal_rating',
    ];

    protected function casts(): array
    {
        return [
            'ingredients' => 'array',
            'keywords' => 'array',
            'is_vegetarian' => 'boolean',
            'personal_rating' => 'integer',
        ];
    }
}
