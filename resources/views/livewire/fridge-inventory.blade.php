<div>
    <div class="mx-auto max-w-7xl px-4 pb-12 pt-4 text-slate-100 sm:px-6 lg:px-8">
        <header class="mb-8 flex flex-col gap-5 border-b border-white/10 pb-7 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.28em] text-emerald-300/80">Kitchen inventory</p>
                <h1 class="mt-2 text-4xl font-bold tracking-tight text-white">My Fridge</h1>
                <p class="mt-2 max-w-xl text-sm text-slate-400">A clear view of what you have and what needs using next.</p>
            </div>
            <a href="{{ route('fridge.create') }}" class="rounded-2xl bg-emerald-500 px-5 py-3 text-center text-sm font-semibold text-slate-950 transition hover:bg-emerald-400">Add item</a>
        </header>

        <div class="grid gap-6 lg:grid-cols-[220px_minmax(0,1fr)]">
            <aside class="space-y-5">
                <section>
                    <div class="mb-3 flex items-center justify-between">
                        <h2 class="text-sm font-semibold uppercase tracking-[0.18em] text-slate-300">Categories</h2>
                        <button type="button" wire:click="clearFilters" class="text-xs text-emerald-300 hover:text-emerald-200">Clear</button>
                    </div>
                    <div class="space-y-1">
                        <button type="button" wire:click="$set('category', '')" class="flex w-full items-center justify-between rounded-xl px-3 py-2.5 text-left text-sm {{ $category === '' ? 'bg-emerald-500/15 text-emerald-200' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                            <span>All items</span><span>{{ $categoryCounts->sum() }}</span>
                        </button>
                        @foreach ($categoryCounts as $name => $total)
                            <button type="button" wire:click="$set('category', '{{ $name }}')" class="flex w-full items-center justify-between rounded-xl px-3 py-2.5 text-left text-sm {{ $category === $name ? 'bg-emerald-500/15 text-emerald-200' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                                <span>{{ $name }}</span><span>{{ $total }}</span>
                            </button>
                        @endforeach
                    </div>
                </section>

                <section class="border-t border-white/10 pt-5">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">At a glance</p>
                    <dl class="mt-3 space-y-3 text-sm">
                        <div class="flex justify-between"><dt class="text-slate-400">Total items</dt><dd class="font-semibold text-white">{{ $categoryCounts->sum() }}</dd></div>
                        <div class="flex justify-between"><dt class="text-slate-400">Needs attention</dt><dd class="font-semibold text-amber-300">{{ $expiringItems->count() }}</dd></div>
                    </dl>
                </section>
            </aside>

            <main class="min-w-0 space-y-6">
                <label class="block">
                    <span class="sr-only">Search items</span>
                    <input type="search" wire:model.live="search" placeholder="Search your fridge" class="w-full rounded-2xl border border-white/10 bg-slate-800/80 px-4 py-3 text-sm text-white placeholder:text-slate-500 focus:border-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/30">
                </label>

                @if ($fridgeItems->isEmpty())
                    <section class="rounded-3xl border border-dashed border-slate-700 px-6 py-16 text-center">
                        <p class="text-lg font-semibold text-white">No items found</p>
                        <p class="mt-2 text-sm text-slate-400">Try a different search or add your first item.</p>
                    </section>
                @else
                    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach ($fridgeItems as $fridgeItem)
                            @php
                                $expirationDate = \Illuminate\Support\Carbon::parse($fridgeItem->expiration_date);
                                $isExpired = $expirationDate->isPast() && !$expirationDate->isToday();
                                $isSoon = !$isExpired && $expirationDate->lte(\Illuminate\Support\Carbon::today()->addDays(3));
                            @endphp
                            <article class="group relative rounded-2xl border border-white/10 bg-slate-800/70 p-5 transition hover:border-emerald-400/40">
                                <button
                                    type="button"
                                    wire:click="deleteItem({{ $fridgeItem->id }})"
                                    wire:confirm="Remove one {{ $fridgeItem->name }} from your fridge?"
                                    aria-label="Remove one {{ $fridgeItem->name }}"
                                    title="Remove one"
                                    class="absolute left-1/2 top-2 flex h-7 w-7 -translate-x-1/2 items-center justify-center rounded-full text-lg leading-none text-slate-500 opacity-0 transition hover:bg-rose-500/15 hover:text-rose-300 focus:opacity-100 focus:outline-none focus:ring-2 focus:ring-rose-400/60 group-hover:opacity-100"
                                >
                                    &times;
                                </button>
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <p class="text-xs font-medium uppercase tracking-[0.16em] text-slate-500">{{ $fridgeItem->category }}</p>
                                        <h2 class="mt-2 text-lg font-semibold text-white">{{ $fridgeItem->name }}</h2>
                                    </div>
                                    <span class="rounded-full px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.12em] {{ $isExpired ? 'bg-rose-500/15 text-rose-200' : ($isSoon ? 'bg-amber-500/15 text-amber-200' : 'bg-emerald-500/15 text-emerald-200') }}">{{ $isExpired ? 'Expired' : ($isSoon ? 'Soon' : 'Fresh') }}</span>
                                </div>
                                <dl class="mt-6 space-y-2 border-t border-white/10 pt-4 text-sm">
                                    <div class="flex justify-between"><dt class="text-slate-400">Quantity</dt><dd class="font-medium text-white">{{ $fridgeItem->quantity }}</dd></div>
                                    <div class="flex justify-between"><dt class="text-slate-400">Use by</dt><dd class="font-medium text-slate-200">{{ $expirationDate->format('M j, Y') }}</dd></div>
                                </dl>
                            </article>
                        @endforeach
                    </div>
                    <div>{{ $fridgeItems->links() }}</div>
                @endif

                @if ($expiringItems->isNotEmpty())
                    <section class="border-t border-white/10 pt-6">
                        <div class="mb-4 flex items-baseline justify-between gap-4">
                            <div><p class="text-xs font-semibold uppercase tracking-[0.18em] text-amber-300/80">Plan ahead</p><h2 class="mt-1 text-xl font-semibold text-white">Use these soon</h2></div>
                            <span class="text-sm text-slate-400">Next 7 days</span>
                        </div>
                        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                            @foreach ($expiringItems as $item)
                                <div class="rounded-2xl border border-amber-500/20 bg-amber-500/5 p-4"><p class="font-medium text-white">{{ $item->name }}</p><p class="mt-1 text-sm text-amber-200">{{ \Illuminate\Support\Carbon::parse($item->expiration_date)->format('M j') }}</p></div>
                            @endforeach
                        </div>
                    </section>
                @endif
            </main>
        </div>
    </div>
</div>
