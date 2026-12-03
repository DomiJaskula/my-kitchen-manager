<x-layout :title="$recipe->name">
    <div class="mx-auto max-w-4xl px-4 pb-12 pt-6 sm:px-6 lg:px-8">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('recipes.index') }}" class="text-sm text-[#CBD5E1] transition hover:text-[#F8FAFC]">Back to recipes</a>
            <div class="flex gap-2">
                <a href="{{ route('recipes.edit', $recipe) }}" class="rounded-md border border-[#2E3F5B] bg-[#1E293B] px-3 py-2 text-sm font-medium text-[#CBD5E1] transition hover:bg-[#273549] hover:text-[#F8FAFC]">Edit recipe</a>
                <a href="{{ route('recipes.index') }}" class="rounded-md bg-[#0284C7] px-3 py-2 text-sm font-medium text-[#F8FAFC] transition hover:bg-[#0369A1]">All recipes</a>
            </div>
        </div>

        <article class="overflow-hidden rounded-lg border border-[#2E3F5B] bg-[#1E293B]">
            <header class="border-b border-[#2E3F5B] px-5 py-6 sm:px-7">
                <div class="flex flex-wrap items-center gap-2 text-sm text-[#94A3B8]">
                    <span>{{ $recipe->category }}</span>
                    <span aria-hidden="true">·</span>
                    <span>{{ $recipe->difficulty }}</span>
                    <span class="rounded-md border px-2 py-1 text-xs {{ in_array($recipe->recipe_type, ['Vegetarian', 'Vegan'], true) ? 'border-emerald-500/25 bg-emerald-500/15 text-emerald-300' : 'border-sky-500/30 bg-sky-500/15 text-sky-300' }}">{{ $recipe->recipe_type }}</span>
                </div>
                <h1 class="mt-3 text-3xl font-semibold tracking-tight text-[#F8FAFC]">{{ $recipe->name }}</h1>
                <p class="mt-3 max-w-2xl text-sm leading-6 text-[#CBD5E1]">{{ $recipe->description }}</p>
            </header>

            <dl class="grid grid-cols-2 divide-x divide-y divide-[#2E3F5B] border-b border-[#2E3F5B] sm:grid-cols-4 sm:divide-y-0">
                <div class="px-5 py-4 sm:px-6">
                    <dt class="text-xs text-[#94A3B8]">Prep time</dt>
                    <dd class="mt-1 text-sm font-medium tabular-nums text-[#F8FAFC]">{{ $recipe->prep_time_minutes }} min</dd>
                </div>
                <div class="px-5 py-4 sm:px-6">
                    <dt class="text-xs text-[#94A3B8]">Cook time</dt>
                    <dd class="mt-1 text-sm font-medium tabular-nums text-[#F8FAFC]">{{ $recipe->cook_time_minutes }} min</dd>
                </div>
                <div class="px-5 py-4 sm:px-6">
                    <dt class="text-xs text-[#94A3B8]">Total time</dt>
                    <dd class="mt-1 text-sm font-medium tabular-nums text-[#F8FAFC]">{{ $recipe->prep_time_minutes + $recipe->cook_time_minutes }} min</dd>
                </div>
                <div class="px-5 py-4 sm:px-6">
                    <dt class="text-xs text-[#94A3B8]">Servings</dt>
                    <dd class="mt-1 text-sm font-medium tabular-nums text-[#F8FAFC]">{{ $recipe->servings }}</dd>
                </div>
            </dl>

            <div class="grid gap-8 px-5 py-6 sm:grid-cols-[minmax(0,1fr)_220px] sm:px-7">
                <section>
                    <h2 class="text-base font-medium text-[#F8FAFC]">Ingredients</h2>
                    <ul class="mt-4 space-y-2">
                        @foreach ($recipe->ingredients as $ingredient)
                            <li class="flex items-center gap-3 text-sm text-[#CBD5E1]">
                                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-sky-400"></span>
                                {{ $ingredient }}
                            </li>
                        @endforeach
                    </ul>

                    @if ($recipe->keywords !== [])
                        <div class="mt-7">
                            <h2 class="text-xs font-medium text-[#94A3B8]">Keywords</h2>
                            <div class="mt-2 flex flex-wrap gap-2">
                                @foreach ($recipe->keywords as $keyword)
                                    <span class="rounded-md bg-[#273549] px-2.5 py-1 text-xs text-[#E2E8F0]">{{ $keyword }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </section>

                <aside class="space-y-4 sm:border-l sm:border-[#2E3F5B] sm:pl-6">
                    <div>
                        <p class="text-xs text-[#94A3B8]">Your rating</p>
                        <p class="mt-1 text-sm text-[#F8FAFC]">
                            @if ($recipe->personal_rating)
                                {{ $recipe->personal_rating }} / 5
                            @else
                                Not rated yet
                            @endif
                        </p>
                    </div>
                </aside>
            </div>
        </article>
    </div>
</x-layout>
