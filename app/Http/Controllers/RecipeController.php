<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class RecipeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('recipes.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('recipes.form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:recipes,name'],
            'description' => ['required', 'string', 'max:2000'],
            'category' => ['required', 'string', 'max:80'],
            'ingredients' => ['required', 'string', 'max:3000'],
            'keywords' => ['nullable', 'string', 'max:1000'],
            'prep_time_minutes' => ['required', 'integer', 'min:0', 'max:1440'],
            'cook_time_minutes' => ['required', 'integer', 'min:0', 'max:1440'],
            'servings' => ['required', 'integer', 'min:1', 'max:30'],
            'difficulty' => ['required', 'in:Easy,Medium,Advanced'],
            'recipe_type' => ['required', 'string', Rule::in(Recipe::TYPES)],
        ]);

        $ingredients = $this->parseList($validated['ingredients']);

        if ($ingredients === []) {
            throw ValidationException::withMessages([
                'ingredients' => 'Add at least one ingredient.',
            ]);
        }

        Recipe::create([
            ...$validated,
            'ingredients' => $ingredients,
            'keywords' => $this->parseList($validated['keywords'] ?? ''),
        ]);

        return redirect()
            ->route('recipes.index')
            ->with('success', 'Recipe added to your collection.');
    }

    /**
     * @return array<int, string>
     */
    private function parseList(string $value): array
    {
        $items = preg_split('/[\r\n,]+/', $value) ?: [];
        $uniqueItems = [];

        foreach ($items as $item) {
            $item = trim($item);

            if ($item !== '') {
                $uniqueItems[strtolower($item)] = $item;
            }
        }

        return array_values($uniqueItems);
    }

    /**
     * Display the specified resource.
     */
    public function show(Recipe $recipe)
    {
        return view('recipes.show', compact('recipe'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Recipe $recipe)
    {
        return view('recipes.form', compact('recipe'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Recipe $recipe)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:recipes,name,'.$recipe->id],
            'description' => ['required', 'string', 'max:2000'],
            'category' => ['required', 'string', 'max:80'],
            'ingredients' => ['required', 'string', 'max:3000'],
            'keywords' => ['nullable', 'string', 'max:1000'],
            'prep_time_minutes' => ['required', 'integer', 'min:0', 'max:1440'],
            'cook_time_minutes' => ['required', 'integer', 'min:0', 'max:1440'],
            'servings' => ['required', 'integer', 'min:1', 'max:30'],
            'difficulty' => ['required', 'in:Easy,Medium,Advanced'],
            'recipe_type' => ['required', 'string', Rule::in(Recipe::TYPES)],
        ]);

        $ingredients = $this->parseList($validated['ingredients']);

        if ($ingredients === []) {
            throw ValidationException::withMessages([
                'ingredients' => 'Add at least one ingredient.',
            ]);
        }

        $recipe->update([
            ...$validated,
            'ingredients' => $ingredients,
            'keywords' => $this->parseList($validated['keywords'] ?? ''),
        ]);

        return redirect()
            ->route('recipes.index')
            ->with('success', 'Recipe updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
