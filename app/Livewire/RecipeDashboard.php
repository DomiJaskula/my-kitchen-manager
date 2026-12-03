<?php

namespace App\Livewire;

use App\Models\FridgeItem;
use App\Models\Recipe;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Livewire\Component;

class RecipeDashboard extends Component
{
    public string $search = '';

    public string $category = '';

    public string $difficulty = '';

    public string $maximumTime = '';

    public string $ratingFilter = '';

    public string $recipeType = '';

    public string $sortBy = 'recommended';

    public bool $useMyFridge = false;

    public function clearFilters(): void
    {
        $this->reset([
            'search',
            'category',
            'difficulty',
            'maximumTime',
            'ratingFilter',
            'recipeType',
            'useMyFridge',
        ]);

        $this->sortBy = 'recommended';
    }

    public function rateRecipe(int $recipeId, int $rating): void
    {
        validator(
            ['recipeId' => $recipeId, 'rating' => $rating],
            [
                'recipeId' => ['required', 'integer', 'exists:recipes,id'],
                'rating' => ['required', 'integer', 'between:1,5'],
            ],
        )->validate();

        Recipe::findOrFail($recipeId)->update(['personal_rating' => $rating]);
    }

    public function clearRating(int $recipeId): void
    {
        Recipe::findOrFail($recipeId)->update(['personal_rating' => null]);
    }

    public function render()
    {
        $query = Recipe::query();

        if ($this->search !== '') {
            $terms = preg_split('/\s+/', trim($this->search), -1, PREG_SPLIT_NO_EMPTY) ?: [];

            foreach ($terms as $term) {
                $query->where(function (Builder $builder) use ($term): void {
                    $pattern = '%'.$term.'%';

                    $builder->where('name', 'like', $pattern)
                        ->orWhere('description', 'like', $pattern)
                        ->orWhere('ingredients', 'like', $pattern)
                        ->orWhere('keywords', 'like', $pattern);
                });
            }
        }

        if ($this->category !== '') {
            $query->where('category', $this->category);
        }

        if ($this->difficulty !== '') {
            $query->where('difficulty', $this->difficulty);
        }

        if (\in_array($this->recipeType, Recipe::TYPES, true)) {
            $query->where('recipe_type', $this->recipeType);
        }

        if (\in_array($this->maximumTime, ['15', '30', '45', '60'], true)) {
            $query->whereRaw('(prep_time_minutes + cook_time_minutes) <= ?', [(int) $this->maximumTime]);
        }

        match ($this->ratingFilter) {
            'rated' => $query->whereNotNull('personal_rating'),
            'unrated' => $query->whereNull('personal_rating'),
            'top' => $query->where('personal_rating', '>=', 4),
            default => null,
        };

        $fridgeIngredients = FridgeItem::query()
            ->where('quantity', '>', 0)
            ->pluck('name')
            ->map(fn (string $name): string => strtolower(trim($name)))
            ->filter()
            ->unique()
            ->values();

        /** @var Collection<int, Recipe> $foundRecipes */
        $foundRecipes = $query->get();

        $recipes = $foundRecipes->map(function (Recipe $recipe) use ($fridgeIngredients): Recipe {
            $matchingIngredients = collect($recipe->ingredients)
                ->filter(fn (string $ingredient): bool => $fridgeIngredients->contains(strtolower(trim($ingredient))))
                ->values();

            $recipe->setAttribute('matching_ingredients', $matchingIngredients->all());
            $recipe->setAttribute('fridge_match_count', $matchingIngredients->count());
            $recipe->setAttribute('total_minutes', $recipe->prep_time_minutes + $recipe->cook_time_minutes);

            return $recipe;
        });

        if ($this->useMyFridge) {
            $recipes = $recipes->filter(fn (Recipe $recipe): bool => $recipe->fridge_match_count > 0);
        }

        $recipes = $this->sortRecipes($recipes)->values();

        return view('livewire.recipe-dashboard', [
            'recipes' => $recipes,
            'categories' => Recipe::query()
                ->selectRaw('category, count(*) as total')
                ->groupBy('category')
                ->orderBy('category')
                ->get(),
            'totalRecipes' => Recipe::count(),
            'recipeTypes' => Recipe::TYPES,
            'quickRecipes' => Recipe::query()
                ->whereRaw('(prep_time_minutes + cook_time_minutes) <= 30')
                ->count(),
            'ratedRecipes' => Recipe::query()->whereNotNull('personal_rating')->count(),
        ]);
    }

    /**
     * @param Collection<int, Recipe> $recipes
     * @return Collection<int, Recipe>
     */
    private function sortRecipes(Collection $recipes): Collection
    {
        return match ($this->sortBy) {
            'quickest' => $recipes->sortBy('total_minutes'),
            'top-rated' => $recipes->sortBy('total_minutes')
                ->sortByDesc('personal_rating'),
            'name' => $recipes->sortBy('name'),
            default => $recipes->sortBy('total_minutes')
                ->sortByDesc('personal_rating')
                ->sortByDesc('fridge_match_count'),
        };
    }
}
