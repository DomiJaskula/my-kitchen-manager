<x-layout title="Add Fridge Item">
    <div class="mx-auto max-w-3xl px-4 pb-12 pt-6 text-[#F8FAFC] sm:px-6 lg:px-8">
        <div class="mb-6">
            <a href="{{ route('fridge.index') }}" class="text-sm text-[#CBD5E1] transition hover:text-[#F8FAFC]">Back to my fridge</a>
            <h1 class="mt-5 text-2xl font-semibold tracking-tight">Add an item</h1>
        </div>

        <form method="POST" action="{{ route('fridge.store') }}" class="rounded-lg border border-[#2E3F5B] bg-[#1E293B] p-5 sm:p-8">
            @csrf
            <h2 class="text-base font-medium">Item details</h2>
            <div class="mt-5 space-y-5">
                <div>
                    <label for="name" class="mb-2 block text-sm text-[#CBD5E1]">Name</label>
                    <input id="name" name="name" value="{{ old('name') }}" required placeholder="e.g. Greek yogurt" class="w-full rounded-md border border-[#2E3F5B] bg-[#1E293B] px-3 py-2 text-sm text-[#F8FAFC] placeholder:text-[#94A3B8] outline-none focus:border-sky-500/50">
                    @error('name')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="category" class="mb-2 block text-sm text-[#CBD5E1]">Category</label>
                        <select id="category" name="category" required class="w-full rounded-md border border-[#2E3F5B] bg-[#1E293B] px-3 py-2 text-sm text-[#F8FAFC] outline-none focus:border-sky-500/50">
                            <option value="">Choose category</option>
                            @foreach (['Fruit', 'Vegetables', 'Meat', 'Dairy', 'Bakery', 'Pantry', 'Drinks'] as $category)
                                <option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}</option>
                            @endforeach
                        </select>
                        @error('category')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="quantity" class="mb-2 block text-sm text-[#CBD5E1]">Quantity</label>
                        <input id="quantity" name="quantity" type="number" min="1" value="{{ old('quantity', 1) }}" required class="w-full rounded-md border border-[#2E3F5B] bg-[#1E293B] px-3 py-2 text-sm tabular-nums text-[#F8FAFC] outline-none focus:border-sky-500/50">
                        @error('quantity')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label for="expiration_date" class="mb-2 block text-sm text-[#CBD5E1]">Expiration date</label>
                    <input id="expiration_date" name="expiration_date" type="date" value="{{ old('expiration_date') }}" required class="w-full rounded-md border border-[#2E3F5B] bg-[#1E293B] px-3 py-2 text-sm tabular-nums text-[#F8FAFC] outline-none focus:border-sky-500/50">
                    @error('expiration_date')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
                </div>
            </div>
            <button type="submit" class="mt-7 rounded-md bg-[#0284C7] px-4 py-2 text-sm font-medium text-[#F8FAFC] transition hover:bg-[#0369A1]">Add item</button>
        </form>
    </div>
</x-layout>
