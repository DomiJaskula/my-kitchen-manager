<div>
    <div class="min-h-[calc(100vh-3.5rem)] lg:grid lg:grid-cols-[220px_minmax(0,1fr)]">
        <aside class="border-b border-[#26334D] bg-[#131C31] px-4 py-5 lg:sticky lg:top-14 lg:h-[calc(100vh-3.5rem)] lg:overflow-y-auto lg:border-b-0 lg:border-r lg:px-5">
            <section>
                <div class="mb-3 flex items-center justify-between">
                    <h2 class="text-sm font-medium text-[#F8FAFC]">Categories</h2>
                    <button type="button" wire:click="clearFilters" class="rounded-md px-2 py-1 text-xs text-[#94A3B8] transition hover:bg-[#273549] hover:text-[#F8FAFC]">Clear</button>
                </div>
                <div class="space-y-1">
                    <button type="button" wire:click="$set('category', '')" class="flex w-full items-center justify-between rounded-md border px-3 py-2 text-left text-sm transition {{ $category === '' ? 'border-sky-500/30 bg-sky-500/15 text-sky-300' : 'border-transparent text-[#CBD5E1] hover:bg-[#273549] hover:text-[#F8FAFC]' }}">
                        <span>All items</span><span class="tabular-nums text-[#94A3B8]">{{ $categoryCounts->sum() }}</span>
                    </button>
                    @foreach ($categoryCounts as $name => $total)
                        <button type="button" wire:click="$set('category', '{{ $name }}')" class="flex w-full items-center justify-between rounded-md border px-3 py-2 text-left text-sm transition {{ $category === $name ? 'border-sky-500/30 bg-sky-500/15 text-sky-300' : 'border-transparent text-[#CBD5E1] hover:bg-[#273549] hover:text-[#F8FAFC]' }}">
                            <span>{{ $name }}</span><span class="tabular-nums text-[#94A3B8]">{{ $total }}</span>
                        </button>
                    @endforeach
                </div>
            </section>
        </aside>

        <main class="min-w-0 px-4 py-6 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-6xl">
                <header class="mb-7 flex flex-col gap-4 border-b border-[#26334D] pb-6 sm:flex-row sm:items-center sm:justify-between">
                    <h1 class="text-2xl font-semibold tracking-tight text-[#F8FAFC]">My fridge</h1>
                    <a href="{{ route('fridge.create') }}" class="inline-flex items-center justify-center rounded-md bg-[#0284C7] px-4 py-2 text-sm font-medium text-[#F8FAFC] transition hover:bg-[#0369A1]">Add item</a>
                </header>

                <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <label class="block min-w-0 flex-1 sm:max-w-md">
                        <span class="sr-only">Search fridge items</span>
                        <input type="search" wire:model.live.debounce.250ms="search" placeholder="Search items..." class="w-full rounded-md border border-[#2E3F5B] bg-[#1E293B] px-3 py-2 text-sm text-[#F8FAFC] placeholder:text-[#94A3B8] outline-none transition focus:border-sky-500/50">
                    </label>

                    <div class="inline-flex w-fit items-center gap-1 rounded-lg border border-[#26334D] bg-[#131C31] p-1" role="group" aria-label="Filter items by expiration">
                        <button type="button" wire:click="$set('statusFilter', 'all')" aria-pressed="{{ $statusFilter === 'all' ? 'true' : 'false' }}" class="rounded-md border px-3 py-1.5 text-sm transition {{ $statusFilter === 'all' ? 'border-sky-500/30 bg-sky-500/15 text-sky-300' : 'border-transparent text-[#CBD5E1] hover:bg-[#273549] hover:text-[#F8FAFC]' }}">
                            All <span class="ml-1 tabular-nums text-[#94A3B8]">{{ $allItemCount }}</span>
                        </button>
                        <button type="button" wire:click="$set('statusFilter', 'expiring')" aria-pressed="{{ $statusFilter === 'expiring' ? 'true' : 'false' }}" class="rounded-md border px-3 py-1.5 text-sm transition {{ $statusFilter === 'expiring' ? 'border-sky-500/30 bg-sky-500/15 text-sky-300' : 'border-transparent text-[#CBD5E1] hover:bg-[#273549] hover:text-[#F8FAFC]' }}">
                            Expiring soon <span class="ml-1 tabular-nums text-[#94A3B8]">{{ $expiringSoonCount }}</span>
                        </button>
                    </div>
                </div>

                @if ($fridgeItems->isEmpty())
                    <section class="rounded-lg border border-dashed border-[#2E3F5B] px-6 py-16 text-center">
                        <p class="text-base font-medium text-[#F8FAFC]">No items found</p>
                        <p class="mt-2 text-sm text-[#94A3B8]">Try another search or add an item to your fridge.</p>
                    </section>
                @else
                    <div class="overflow-x-auto rounded-lg border border-[#2E3F5B] bg-[#1E293B]">
                        <table class="w-full min-w-[680px] border-collapse text-left">
                            <thead>
                                <tr class="border-b border-[#2E3F5B] bg-[#131C31] text-xs font-medium text-[#94A3B8]">
                                    <th scope="col" class="px-4 py-3 font-medium">Item</th>
                                    <th scope="col" class="px-4 py-3 font-medium">Category</th>
                                    <th scope="col" class="px-4 py-3 font-medium">Quantity</th>
                                    <th scope="col" class="px-4 py-3 font-medium">Expiration date</th>
                                    <th scope="col" class="w-12 px-2 py-3"><span class="sr-only">Actions</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($fridgeItems as $fridgeItem)
                                    @php
                                        $expirationDate = \Illuminate\Support\Carbon::parse($fridgeItem->expiration_date);
                                        $today = \Illuminate\Support\Carbon::today();
                                        $isExpired = $expirationDate->lt($today);
                                        $isExpiringSoon = !$isExpired && $expirationDate->lte($today->copy()->addDays(5));
                                    @endphp
                                    <tr wire:key="fridge-item-{{ $fridgeItem->id }}" class="group border-b border-[#2E3F5B] transition last:border-b-0 hover:bg-[#273549]">
                                        <th scope="row" class="px-4 py-3.5 text-sm font-medium text-[#F8FAFC]">{{ $fridgeItem->name }}</th>
                                        <td class="px-4 py-3.5 text-sm text-[#CBD5E1]">{{ $fridgeItem->category }}</td>
                                        <td class="px-4 py-3.5">
                                            <div class="inline-flex items-center gap-1 rounded-md border border-[#2E3F5B] bg-[#131C31] p-0.5">
                                                <button type="button" wire:click="decrementItem({{ $fridgeItem->id }})" @if ($fridgeItem->quantity === 1) wire:confirm="Use the last {{ $fridgeItem->name }} and remove it from your fridge?" @endif aria-label="Use one {{ $fridgeItem->name }}" title="Use one" class="flex h-7 w-7 items-center justify-center rounded text-sm text-[#94A3B8] transition hover:bg-[#273549] hover:text-[#F8FAFC] focus:outline-none focus:ring-1 focus:ring-sky-400/50">−</button>
                                                <span class="min-w-7 px-1 text-center text-sm tabular-nums text-[#F8FAFC]">{{ $fridgeItem->quantity }}</span>
                                                <button type="button" wire:click="incrementItem({{ $fridgeItem->id }})" aria-label="Add one {{ $fridgeItem->name }}" title="Add one" class="flex h-7 w-7 items-center justify-center rounded text-sm text-[#94A3B8] transition hover:bg-[#273549] hover:text-[#F8FAFC] focus:outline-none focus:ring-1 focus:ring-sky-400/50">+</button>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3.5">
                                            <span class="inline-flex items-center gap-2 whitespace-nowrap text-sm tabular-nums {{ $isExpiringSoon ? 'text-amber-300' : 'text-[#94A3B8]' }}">
                                                <span class="h-1.5 w-1.5 rounded-full {{ $isExpiringSoon ? 'bg-amber-300' : 'bg-[#94A3B8]' }}"></span>
                                                {{ $expirationDate->format('M j, Y') }}
                                                @if ($isExpired)
                                                    <span class="text-xs text-[#94A3B8]">Expired</span>
                                                @elseif ($isExpiringSoon)
                                                    <span class="rounded-md border border-amber-500/30 bg-amber-500/15 px-2 py-0.5 text-xs text-amber-300">Expiring soon</span>
                                                @endif
                                            </span>
                                        </td>
                                        <td class="px-2 py-3.5 text-right">
                                            <button type="button" wire:click="deleteItem({{ $fridgeItem->id }})" wire:confirm="Remove all {{ $fridgeItem->name }} from your fridge?" aria-label="Delete {{ $fridgeItem->name }}" title="Delete item" class="inline-flex h-8 w-8 items-center justify-center rounded-md text-[#94A3B8] opacity-0 transition hover:bg-[#273549] hover:text-[#F8FAFC] focus:opacity-100 focus:outline-none focus:ring-1 focus:ring-sky-400/50 group-hover:opacity-100">
                                                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true" class="h-4 w-4">
                                                    <path d="M4.5 6h11m-9.5 0 .6 10h7.8l.6-10M8 6V4h4v2m-3 3v4m2-4v4" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.4" />
                                                </svg>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">{{ $fridgeItems->links() }}</div>
                @endif
            </div>
        </main>
    </div>
</div>
