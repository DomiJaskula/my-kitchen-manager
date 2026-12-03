<x-layout title="Home">
    <div class="mx-auto max-w-7xl px-4 pb-12 pt-6 sm:px-6 lg:px-8">
        <header class="mb-7 flex flex-col gap-4 border-b border-[#26334D] pb-6 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-[#F8FAFC]">Kitchen dashboard</h1>
                <p class="mt-1 text-sm text-[#94A3B8]">A clear view of your ingredients and what to cook next.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('fridge.create') }}" class="rounded-md bg-[#0284C7] px-3 py-2 text-sm font-medium text-[#F8FAFC] transition hover:bg-[#0369A1]">Add item</a>
                <a href="{{ route('recipes.create') }}" class="rounded-md border border-[#2E3F5B] bg-[#1E293B] px-3 py-2 text-sm font-medium text-[#CBD5E1] transition hover:bg-[#273549] hover:text-[#F8FAFC]">Add recipe</a>
                <a href="{{ route('schedules.index') }}" class="rounded-md border border-[#2E3F5B] bg-[#1E293B] px-3 py-2 text-sm font-medium text-[#CBD5E1] transition hover:bg-[#273549] hover:text-[#F8FAFC]">Meal plan</a>
            </div>
        </header>

        @if (session('success'))
            <div role="status" class="mb-6 rounded-lg border border-[#2E3F5B] bg-[#1E293B] px-4 py-3 text-sm text-[#CBD5E1]">{{ session('success') }}</div>
        @endif

        <section class="mb-7 grid gap-3 sm:grid-cols-3" aria-label="Kitchen summary">
            <div class="rounded-lg border border-[#2E3F5B] bg-[#1E293B] px-4 py-3">
                <p class="text-sm text-[#94A3B8]">Fridge items</p>
                <p class="mt-2 text-2xl font-semibold tabular-nums text-[#F8FAFC]">{{ $totalFridgeItems }}</p>
            </div>
            <div class="rounded-lg border border-[#2E3F5B] bg-[#1E293B] px-4 py-3">
                <p class="text-sm text-[#94A3B8]">Low stock</p>
                <p class="mt-2 text-2xl font-semibold tabular-nums text-[#F8FAFC]">{{ $lowStockCount }}</p>
            </div>
            <div class="rounded-lg border border-[#2E3F5B] bg-[#1E293B] px-4 py-3">
                <p class="text-sm text-[#94A3B8]">Recipes</p>
                <p class="mt-2 text-2xl font-semibold tabular-nums text-[#F8FAFC]">{{ $totalRecipes }}</p>
            </div>
        </section>

        <div class="grid gap-4 xl:grid-cols-2">
            <section class="rounded-lg border border-[#2E3F5B] bg-[#1E293B]">
                <div class="flex items-start justify-between gap-4 border-b border-[#2E3F5B] px-4 py-4">
                    <div>
                        <h2 class="font-medium text-[#F8FAFC]">Low stock</h2>
                        <p class="mt-1 text-xs text-[#94A3B8]">Items with quantity {{ $lowStockThreshold }} or less</p>
                    </div>
                    <a href="{{ route('fridge.index') }}" class="text-sm text-sky-300 transition hover:text-sky-200">View fridge</a>
                </div>
                <div class="divide-y divide-[#2E3F5B]">
                    @forelse ($lowStockItems as $item)
                        <div class="flex items-center justify-between gap-4 px-4 py-3">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-[#F8FAFC]">{{ $item->name }}</p>
                                <p class="mt-0.5 text-xs text-[#94A3B8]">{{ $item->category }}</p>
                            </div>
                            <div class="flex shrink-0 items-center gap-3">
                                <span class="rounded-md border border-amber-500/30 bg-amber-500/15 px-2 py-1 text-xs tabular-nums text-amber-300">{{ $item->quantity }}</span>
                                <a href="{{ route('fridge.edit', $item) }}" class="text-xs text-[#CBD5E1] transition hover:text-[#F8FAFC]">Edit</a>
                            </div>
                        </div>
                    @empty
                        <p class="px-4 py-6 text-sm text-[#94A3B8]">Nothing is running low right now.</p>
                    @endforelse
                </div>
            </section>

            <section class="rounded-lg border border-[#2E3F5B] bg-[#1E293B]">
                <div class="flex items-start justify-between gap-4 border-b border-[#2E3F5B] px-4 py-4">
                    <div>
                        <h2 class="font-medium text-[#F8FAFC]">Cook with what you have</h2>
                        <p class="mt-1 text-xs text-[#94A3B8]">Ranked by combined quantity of matching ingredients</p>
                    </div>
                    <a href="{{ route('recipes.index') }}" class="text-sm text-sky-300 transition hover:text-sky-200">All recipes</a>
                </div>
                <div class="divide-y divide-[#2E3F5B]">
                    @forelse ($recipeSuggestions as $recipe)
                        <div class="px-4 py-3">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <h3 class="truncate text-sm font-medium text-[#F8FAFC]">
                                        <a href="{{ route('recipes.show', $recipe) }}" class="transition hover:text-sky-300 focus-visible:underline">{{ $recipe->name }}</a>
                                    </h3>
                                    <p class="mt-0.5 text-xs text-[#94A3B8]">{{ $recipe->category }} · {{ $recipe->prep_time_minutes + $recipe->cook_time_minutes }} min</p>
                                </div>
                                <span class="shrink-0 rounded-md border border-emerald-500/25 bg-emerald-500/15 px-2 py-1 text-xs tabular-nums text-emerald-300">Matched stock {{ $recipe->fridge_quantity_score }}</span>
                            </div>
                            <div class="mt-2 flex flex-wrap gap-1.5">
                                @foreach ($recipe->fridge_matches as $match)
                                    <span class="rounded-md bg-[#273549] px-2 py-1 text-xs text-[#E2E8F0]">{{ $match['name'] }} · {{ $match['quantity'] }}</span>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <p class="px-4 py-6 text-sm text-[#94A3B8]">Add recipes and matching fridge ingredients to get cooking ideas here.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-layout>
