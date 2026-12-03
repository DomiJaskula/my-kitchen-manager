<?php

namespace App\Http\Controllers;

use App\Models\FridgeItem;
use App\Models\Recipe;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    private const LOW_STOCK_THRESHOLD = 2;

    public function index()
    {
        $fridgeItems = FridgeItem::query()->orderBy('name')->get();
        $stockByIngredient = $fridgeItems
            ->groupBy(fn (FridgeItem $item): string => strtolower(trim((string) $item->getAttribute('name'))))
            ->map(fn (Collection $items): int => $items->sum('quantity'));
        /** @var Collection<int, Recipe> $recipes */
        $recipes = Recipe::query()->get();

        $recipeSuggestions = $recipes
            ->map(function (Recipe $recipe) use ($stockByIngredient): Recipe {
                $fridgeMatches = collect($recipe->ingredients)
                    ->map(function (string $ingredient) use ($stockByIngredient): ?array {
                        $key = strtolower(trim($ingredient));

                        if (! $stockByIngredient->has($key)) {
                            return null;
                        }

                        return [
                            'name' => $ingredient,
                            'quantity' => $stockByIngredient->get($key),
                        ];
                    })
                    ->filter()
                    ->values();

                $recipe->setAttribute('fridge_matches', $fridgeMatches->all());
                $recipe->setAttribute('fridge_quantity_score', $fridgeMatches->sum('quantity'));

                return $recipe;
            })
            ->filter(fn (Recipe $recipe): bool => (int) $recipe->getAttribute('fridge_quantity_score') > 0)
            ->sortByDesc('fridge_quantity_score')
            ->take(4)
            ->values();

        return view('home', [
            'lowStockItems' => FridgeItem::query()
                ->where('quantity', '<=', self::LOW_STOCK_THRESHOLD)
                ->orderBy('quantity')
                ->orderBy('name')
                ->get(),
            'recipeSuggestions' => $recipeSuggestions,
            'totalFridgeItems' => $fridgeItems->count(),
            'lowStockCount' => FridgeItem::query()
                ->where('quantity', '<=', self::LOW_STOCK_THRESHOLD)
                ->count(),
            'totalRecipes' => Recipe::count(),
            'lowStockThreshold' => self::LOW_STOCK_THRESHOLD,
        ]);
    }
}
