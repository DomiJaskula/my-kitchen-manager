@php($isEditing = isset($recipe))

<x-layout :title="$isEditing ? 'Edit Recipe' : 'Add Recipe'">
    <div class="mx-auto max-w-3xl px-4 pb-12 pt-6 text-[#F8FAFC] sm:px-6 lg:px-8">
        <div class="mb-6">
            <a href="{{ route('recipes.index') }}" class="text-sm text-[#CBD5E1] transition hover:text-[#F8FAFC]">Back to recipes</a>
            <h1 class="mt-5 text-2xl font-semibold tracking-tight">{{ $isEditing ? 'Edit recipe' : 'Add a recipe' }}</h1>
        </div>

        <form method="POST" action="{{ $isEditing ? route('recipes.update', $recipe) : route('recipes.store') }}" class="rounded-lg border border-[#2E3F5B] bg-[#1E293B] p-5 sm:p-8">
            @csrf
            @if ($isEditing)
                @method('PUT')
            @endif
            <div class="space-y-5">
                <div>
                    <label for="name" class="mb-2 block text-sm text-[#CBD5E1]">Recipe name</label>
                    <input id="name" name="name" value="{{ old('name', $recipe->name ?? '') }}" required maxlength="255" placeholder="e.g. Creamy tomato pasta" class="w-full rounded-md border border-[#2E3F5B] bg-[#1E293B] px-3 py-2 text-sm text-[#F8FAFC] placeholder:text-[#94A3B8] outline-none focus:border-sky-500/50">
                    @error('name')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="description" class="mb-2 block text-sm text-[#CBD5E1]">Short description</label>
                    <textarea id="description" name="description" rows="3" required maxlength="2000" placeholder="What makes this recipe worth cooking?" class="w-full rounded-md border border-[#2E3F5B] bg-[#1E293B] px-3 py-2 text-sm text-[#F8FAFC] placeholder:text-[#94A3B8] outline-none focus:border-sky-500/50">{{ old('description', $recipe->description ?? '') }}</textarea>
                    @error('description')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="category" class="mb-2 block text-sm text-[#CBD5E1]">Category</label>
                        <input id="category" name="category" value="{{ old('category', $recipe->category ?? '') }}" required maxlength="80" placeholder="e.g. Dinner" class="w-full rounded-md border border-[#2E3F5B] bg-[#1E293B] px-3 py-2 text-sm text-[#F8FAFC] placeholder:text-[#94A3B8] outline-none focus:border-sky-500/50">
                        @error('category')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="difficulty" class="mb-2 block text-sm text-[#CBD5E1]">Difficulty</label>
                        <select id="difficulty" name="difficulty" required class="w-full rounded-md border border-[#2E3F5B] bg-[#1E293B] px-3 py-2 text-sm text-[#F8FAFC] outline-none focus:border-sky-500/50">
                            @foreach (['Easy', 'Medium', 'Advanced'] as $difficulty)
                                <option value="{{ $difficulty }}" @selected(old('difficulty', $recipe->difficulty ?? 'Easy') === $difficulty)>{{ $difficulty }}</option>
                            @endforeach
                        </select>
                        @error('difficulty')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label for="ingredients" class="mb-2 block text-sm text-[#CBD5E1]">Ingredients</label>
                    <textarea id="ingredients" name="ingredients" rows="5" required placeholder="One ingredient per line, or separate them with commas&#10;e.g. eggs&#10;spinach&#10;feta" class="w-full rounded-md border border-[#2E3F5B] bg-[#1E293B] px-3 py-2 text-sm text-[#F8FAFC] placeholder:text-[#94A3B8] outline-none focus:border-sky-500/50">{{ old('ingredients', isset($recipe) ? implode("\n", $recipe->ingredients) : '') }}</textarea>
                    <p class="mt-1 text-xs text-[#94A3B8]">Ingredients can be matched against items in your fridge.</p>
                    @error('ingredients')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="keywords" class="mb-2 block text-sm text-[#CBD5E1]">Search keywords <span class="text-[#94A3B8]">Optional</span></label>
                    <input id="keywords" name="keywords" value="{{ old('keywords', isset($recipe) ? implode(', ', $recipe->keywords) : '') }}" placeholder="quick, vegetarian, comfort food" class="w-full rounded-md border border-[#2E3F5B] bg-[#1E293B] px-3 py-2 text-sm text-[#F8FAFC] placeholder:text-[#94A3B8] outline-none focus:border-sky-500/50">
                    @error('keywords')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
                </div>

                <div class="grid gap-5 sm:grid-cols-3">
                    <div>
                        <label for="prep_time_minutes" class="mb-2 block text-sm text-[#CBD5E1]">Prep (minutes)</label>
                        <input id="prep_time_minutes" name="prep_time_minutes" type="number" min="0" max="1440" value="{{ old('prep_time_minutes', $recipe->prep_time_minutes ?? 10) }}" required class="w-full rounded-md border border-[#2E3F5B] bg-[#1E293B] px-3 py-2 text-sm tabular-nums text-[#F8FAFC] outline-none focus:border-sky-500/50">
                        @error('prep_time_minutes')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="cook_time_minutes" class="mb-2 block text-sm text-[#CBD5E1]">Cook (minutes)</label>
                        <input id="cook_time_minutes" name="cook_time_minutes" type="number" min="0" max="1440" value="{{ old('cook_time_minutes', $recipe->cook_time_minutes ?? 15) }}" required class="w-full rounded-md border border-[#2E3F5B] bg-[#1E293B] px-3 py-2 text-sm tabular-nums text-[#F8FAFC] outline-none focus:border-sky-500/50">
                        @error('cook_time_minutes')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="servings" class="mb-2 block text-sm text-[#CBD5E1]">Servings</label>
                        <input id="servings" name="servings" type="number" min="1" max="30" value="{{ old('servings', $recipe->servings ?? 2) }}" required class="w-full rounded-md border border-[#2E3F5B] bg-[#1E293B] px-3 py-2 text-sm tabular-nums text-[#F8FAFC] outline-none focus:border-sky-500/50">
                        @error('servings')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label for="recipe_type" class="mb-2 block text-sm text-[#CBD5E1]">Recipe type</label>
                    <select id="recipe_type" name="recipe_type" required class="w-full rounded-md border border-[#2E3F5B] bg-[#1E293B] px-3 py-2 text-sm text-[#F8FAFC] outline-none focus:border-sky-500/50">
                        <option value="">Select a type</option>
                        @foreach (\App\Models\Recipe::TYPES as $type)
                            <option value="{{ $type }}" @selected(old('recipe_type', $recipe->recipe_type ?? '') === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                    @error('recipe_type')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="mt-7 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                <a href="{{ route('recipes.index') }}" class="rounded-md border border-[#2E3F5B] px-4 py-2 text-center text-sm font-medium text-[#CBD5E1] transition hover:bg-[#273549] hover:text-[#F8FAFC]">Cancel</a>
                <button type="submit" class="rounded-md bg-[#0284C7] px-4 py-2 text-sm font-medium text-[#F8FAFC] transition hover:bg-[#0369A1]">{{ $isEditing ? 'Save changes' : 'Save recipe' }}</button>
            </div>
        </form>
    </div>
</x-layout>
