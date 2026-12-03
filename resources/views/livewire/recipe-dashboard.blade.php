<div class="lg:grid lg:grid-cols-[220px_minmax(0,1fr)]">
    <aside class="border-b border-[#26334D] bg-[#131C31] px-4 py-5 lg:sticky lg:top-14 lg:h-[calc(100vh-3.5rem)] lg:overflow-y-auto lg:border-b-0 lg:border-r lg:px-5">
        <section>
            <div class="mb-3 flex items-center justify-between">
                <h2 class="text-sm font-medium text-[#F8FAFC]">Categories</h2>
                <button type="button" wire:click="clearFilters" class="rounded-md px-2 py-1 text-xs text-[#94A3B8] transition hover:bg-[#273549] hover:text-[#F8FAFC]">Clear</button>
            </div>
            <div class="space-y-1">
                <button type="button" wire:click="$set('category', '')" class="flex w-full items-center justify-between rounded-md border px-3 py-2 text-left text-sm transition {{ $category === '' ? 'border-sky-500/30 bg-sky-500/15 text-sky-300' : 'border-transparent text-[#CBD5E1] hover:bg-[#273549] hover:text-[#F8FAFC]' }}">
                    <span>All recipes</span><span class="tabular-nums text-[#94A3B8]">{{ $totalRecipes }}</span>
                </button>
                @foreach ($categories as $recipeCategory)
                    <button type="button" wire:click="$set('category', '{{ $recipeCategory->category }}')" class="flex w-full items-center justify-between rounded-md border px-3 py-2 text-left text-sm transition {{ $category === $recipeCategory->category ? 'border-sky-500/30 bg-sky-500/15 text-sky-300' : 'border-transparent text-[#CBD5E1] hover:bg-[#273549] hover:text-[#F8FAFC]' }}">
                        <span>{{ $recipeCategory->category }}</span><span class="tabular-nums text-[#94A3B8]">{{ $recipeCategory->total }}</span>
                    </button>
                @endforeach
            </div>
        </section>

        <section class="mt-6 space-y-3 border-t border-[#26334D] pt-5">
            <h2 class="text-sm font-medium text-[#F8FAFC]">Smart filters</h2>
            <label class="flex cursor-pointer items-start gap-3 rounded-md border border-[#2E3F5B] bg-[#1E293B] p-3 transition hover:bg-[#273549]">
                <input type="checkbox" wire:model.live="useMyFridge" class="mt-0.5 rounded border-[#2E3F5B] bg-[#1E293B] text-sky-500 focus:ring-sky-400/50">
                <span><span class="block text-sm text-[#F8FAFC]">Use my fridge</span><span class="mt-1 block text-xs text-[#94A3B8]">Show recipes with ingredients you have</span></span>
            </label>
            <label class="block">
                <span class="mb-2 block text-xs text-[#94A3B8]">Recipe type</span>
                <select wire:model.live="recipeType" class="w-full rounded-md border border-[#2E3F5B] bg-[#1E293B] px-3 py-2 text-sm text-[#F8FAFC] outline-none focus:border-sky-500/50">
                    <option value="">Any type</option>
                    @foreach ($recipeTypes as $type)
                        <option value="{{ $type }}">{{ $type }}</option>
                    @endforeach
                </select>
            </label>
        </section>

        <section class="mt-6 space-y-4 border-t border-[#26334D] pt-5">
            <h2 class="text-sm font-medium text-[#F8FAFC]">Refine</h2>
            <label class="block">
                <span class="mb-2 block text-xs text-[#94A3B8]">Difficulty</span>
                <select wire:model.live="difficulty" class="w-full rounded-md border border-[#2E3F5B] bg-[#1E293B] px-3 py-2 text-sm text-[#F8FAFC] outline-none focus:border-sky-500/50">
                    <option value="">Any level</option>
                    <option value="Easy">Easy</option>
                    <option value="Medium">Medium</option>
                    <option value="Advanced">Advanced</option>
                </select>
            </label>
            <label class="block">
                <span class="mb-2 block text-xs text-[#94A3B8]">Total time</span>
                <select wire:model.live="maximumTime" class="w-full rounded-md border border-[#2E3F5B] bg-[#1E293B] px-3 py-2 text-sm text-[#F8FAFC] outline-none focus:border-sky-500/50">
                    <option value="">Any time</option>
                    <option value="15">15 minutes or less</option>
                    <option value="30">30 minutes or less</option>
                    <option value="45">45 minutes or less</option>
                    <option value="60">1 hour or less</option>
                </select>
            </label>
            <label class="block">
                <span class="mb-2 block text-xs text-[#94A3B8]">Your rating</span>
                <select wire:model.live="ratingFilter" class="w-full rounded-md border border-[#2E3F5B] bg-[#1E293B] px-3 py-2 text-sm text-[#F8FAFC] outline-none focus:border-sky-500/50">
                    <option value="">Any rating</option>
                    <option value="top">4 stars and up</option>
                    <option value="rated">Rated by me</option>
                    <option value="unrated">Not rated yet</option>
                </select>
            </label>
        </section>
    </aside>

    <main class="min-w-0 px-4 pb-12 pt-6 text-[#F8FAFC] sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <header class="mb-7 flex flex-col gap-4 border-b border-[#26334D] pb-6 sm:flex-row sm:items-center sm:justify-between">
                <h1 class="text-2xl font-semibold tracking-tight">Recipes</h1>
                <div class="flex flex-col gap-2 sm:flex-row">
                    <a href="{{ route('fridge.index') }}" class="rounded-md border border-[#2E3F5B] bg-[#1E293B] px-4 py-2 text-center text-sm font-medium text-[#CBD5E1] transition hover:bg-[#273549] hover:text-[#F8FAFC]">My fridge</a>
                    <a href="{{ route('recipes.create') }}" class="rounded-md bg-[#0284C7] px-4 py-2 text-center text-sm font-medium text-[#F8FAFC] transition hover:bg-[#0369A1]">Add recipe</a>
                </div>
            </header>

            @if (session('success'))
                <div role="status" class="mb-6 rounded-lg border border-[#2E3F5B] bg-[#1E293B] px-4 py-3 text-sm text-[#CBD5E1]">{{ session('success') }}</div>
            @endif

            <section class="mb-7 grid gap-3 sm:grid-cols-3">
                <div class="rounded-lg border border-[#2E3F5B] bg-[#1E293B] px-4 py-3">
                    <p class="text-sm text-[#94A3B8]">Recipes to explore</p>
                    <p class="mt-2 text-2xl font-semibold tabular-nums text-[#F8FAFC]">{{ $totalRecipes }}</p>
                </div>
                <div class="rounded-lg border border-[#2E3F5B] bg-[#1E293B] px-4 py-3">
                    <p class="text-sm text-[#94A3B8]">Ready in 30 minutes</p>
                    <p class="mt-2 text-2xl font-semibold tabular-nums text-[#F8FAFC]">{{ $quickRecipes }}</p>
                </div>
                <div class="rounded-lg border border-[#2E3F5B] bg-[#1E293B] px-4 py-3">
                    <p class="text-sm text-[#94A3B8]">Rated by you</p>
                    <p class="mt-2 text-2xl font-semibold tabular-nums text-[#F8FAFC]">{{ $ratedRecipes }}</p>
                </div>
            </section>

            <div class="space-y-4">
                <div class="flex flex-col gap-2 sm:flex-row">
                    <label class="block min-w-0 flex-1">
                        <span class="sr-only">Search recipe names, ingredients, or keywords</span>
                        <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search names, ingredients, or keywords..." class="w-full rounded-md border border-[#2E3F5B] bg-[#1E293B] px-3 py-2 text-sm text-[#F8FAFC] placeholder:text-[#94A3B8] outline-none focus:border-sky-500/50">
                    </label>
                    <label class="block sm:w-44">
                        <span class="sr-only">Sort recipes</span>
                        <select wire:model.live="sortBy" class="w-full rounded-md border border-[#2E3F5B] bg-[#1E293B] px-3 py-2 text-sm text-[#F8FAFC] outline-none focus:border-sky-500/50">
                            <option value="recommended">Recommended</option>
                            <option value="quickest">Quickest first</option>
                            <option value="top-rated">Your top rated</option>
                            <option value="name">Name A-Z</option>
                        </select>
                    </label>
                </div>

                <div class="flex items-center justify-between text-sm text-[#94A3B8]">
                    <p class="tabular-nums">{{ $recipes->count() }} {{ \Illuminate\Support\Str::plural('recipe', $recipes->count()) }}</p>
                    <span wire:loading>Updating...</span>
                </div>

                @if ($recipes->isEmpty())
                    <section class="rounded-lg border border-dashed border-[#2E3F5B] px-6 py-16 text-center">
                        <p class="text-base font-medium text-[#F8FAFC]">No recipes match those filters</p>
                        <p class="mt-2 text-sm text-[#94A3B8]">Try another search or clear some filters.</p>
                        <button type="button" wire:click="clearFilters" class="mt-5 rounded-md border border-[#2E3F5B] px-3 py-2 text-sm text-[#CBD5E1] transition hover:bg-[#273549] hover:text-[#F8FAFC]">Clear filters</button>
                    </section>
                @else
                    <div class="grid gap-3 sm:grid-cols-2 2xl:grid-cols-3">
                        @foreach ($recipes as $recipe)
                            <article wire:key="recipe-{{ $recipe->id }}" class="flex flex-col rounded-lg border border-[#2E3F5B] bg-[#1E293B] p-4 transition hover:bg-[#273549]">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="text-xs text-[#94A3B8]">{{ $recipe->category }}</p>
                                        <h2 class="mt-1 text-base font-medium text-[#F8FAFC]">
                                            <a href="{{ route('recipes.show', $recipe) }}" class="transition hover:text-sky-300 focus-visible:underline">{{ $recipe->name }}</a>
                                        </h2>
                                    </div>
                                    <div class="flex shrink-0 items-center gap-2">
                                        <a href="{{ route('recipes.edit', $recipe) }}" class="rounded-md px-2 py-1 text-xs text-[#CBD5E1] transition hover:bg-[#273549] hover:text-[#F8FAFC]">Edit</a>
                                        <span class="rounded-md border px-2 py-1 text-xs {{ in_array($recipe->recipe_type, ['Vegetarian', 'Vegan'], true) ? 'border-emerald-500/25 bg-emerald-500/15 text-emerald-300' : 'border-sky-500/30 bg-sky-500/15 text-sky-300' }}">{{ $recipe->recipe_type }}</span>
                                    </div>
                                </div>

                                <p class="mt-2 min-h-10 text-sm leading-5 text-[#CBD5E1]">{{ $recipe->description }}</p>

                                <dl class="mt-3 grid grid-cols-3 gap-2 border-y border-[#2E3F5B] py-3 text-xs">
                                    <div><dt class="text-[#94A3B8]">Total</dt><dd class="mt-1 font-medium tabular-nums text-[#F8FAFC]">{{ $recipe->total_minutes }} min</dd></div>
                                    <div><dt class="text-[#94A3B8]">Level</dt><dd class="mt-1 font-medium text-[#F8FAFC]">{{ $recipe->difficulty }}</dd></div>
                                    <div><dt class="text-[#94A3B8]">Serves</dt><dd class="mt-1 font-medium tabular-nums text-[#F8FAFC]">{{ $recipe->servings }}</dd></div>
                                </dl>

                                <div class="mt-3">
                                    <div class="mb-2 flex items-center justify-between gap-2">
                                        <h3 class="text-xs font-medium text-[#94A3B8]">Ingredients</h3>
                                        @if ($recipe->fridge_match_count > 0)
                                            <span class="rounded-md border border-emerald-500/25 bg-emerald-500/15 px-2 py-1 text-xs text-emerald-300">{{ $recipe->fridge_match_count }} in your fridge</span>
                                        @endif
                                    </div>
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach ($recipe->ingredients as $ingredient)
                                            <span class="rounded-md bg-[#273549] px-2 py-1 text-xs text-[#E2E8F0]">{{ $ingredient }}</span>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="mt-auto border-t border-[#2E3F5B] pt-3">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-xs text-[#CBD5E1]">Your rating</span>
                                        @if ($recipe->personal_rating)
                                            <span class="text-xs tabular-nums text-[#CBD5E1]">Rated {{ $recipe->personal_rating }} of 5</span>
                                        @else
                                            <span class="text-xs text-[#94A3B8]">Not rated</span>
                                        @endif
                                    </div>
                                    <div class="mt-1 flex items-center justify-between">
                                        <div class="flex items-center" role="group" aria-label="Rate {{ $recipe->name }}">
                                            @for ($rating = 1; $rating <= 5; $rating++)
                                                <button type="button" wire:click="rateRecipe({{ $recipe->id }}, {{ $rating }})" aria-label="Rate {{ $recipe->name }} {{ $rating }} out of 5" title="{{ $rating }} out of 5" class="rounded p-1 transition hover:bg-[#273549] focus:outline-none focus:ring-1 focus:ring-sky-400/50">
                                                    <svg viewBox="0 0 20 20" aria-hidden="true" class="h-4 w-4 {{ $recipe->personal_rating >= $rating ? 'fill-sky-300 text-sky-300' : 'fill-none text-[#94A3B8]' }}">
                                                        <path stroke="currentColor" stroke-width="1.5" d="m10 2.5 2.3 4.7 5.2.8-3.75 3.65.88 5.15L10 14.37l-4.63 2.43.88-5.15L2.5 8l5.2-.8L10 2.5Z" />
                                                    </svg>
                                                </button>
                                            @endfor
                                        </div>
                                        @if ($recipe->personal_rating)
                                            <button type="button" wire:click="clearRating({{ $recipe->id }})" class="rounded px-2 py-1 text-xs text-[#94A3B8] transition hover:bg-[#273549] hover:text-[#F8FAFC]">Clear</button>
                                        @endif
                                    </div>
                                </div>

                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </main>
</div>
