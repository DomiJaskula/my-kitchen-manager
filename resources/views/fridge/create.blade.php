<x-layout title="Add Fridge Item">
	<div class="mx-auto max-w-3xl px-4 pb-12 text-slate-100 sm:px-6 lg:px-8">
		<div class="mb-6">
			<a href="{{ route('fridge.index') }}" class="text-sm text-emerald-300 transition hover:text-emerald-200">Back to My Fridge</a>
			<p class="mt-6 text-xs font-semibold uppercase tracking-[0.28em] text-emerald-300/80">Inventory overview</p>
			<h1 class="mt-2 text-3xl font-bold tracking-tight text-white">Add an item</h1>
			<p class="mt-2 text-sm text-slate-400">Record the essentials and keep expiry dates visible.</p>
		</div>

		<form method="POST" action="{{ route('fridge.store') }}" class="rounded-3xl border border-white/10 bg-slate-800/80 p-5 shadow-xl shadow-slate-950/30 sm:p-8">
			@csrf
			<h2 class="text-lg font-semibold text-white">Item details</h2>
			<div class="mt-5 space-y-5">
					<div>
						<label for="name" class="mb-2 block text-sm font-medium text-slate-200">Name</label>
						<input id="name" name="name" value="{{ old('name') }}" required placeholder="e.g. Greek yogurt" class="w-full rounded-2xl border border-slate-700 bg-slate-900/90 px-4 py-3 text-sm text-white placeholder:text-slate-500 focus:border-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/30">
						@error('name')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
					</div>

					<div class="grid gap-5 sm:grid-cols-2">
						<div>
							<label for="category" class="mb-2 block text-sm font-medium text-slate-200">Category</label>
							<select id="category" name="category" required class="w-full rounded-2xl border border-slate-700 bg-slate-900/90 px-4 py-3 text-sm text-white focus:border-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/30">
								<option value="">Choose category</option>
								@foreach (['Fruit', 'Vegetables', 'Meat', 'Dairy', 'Bakery', 'Pantry', 'Drinks'] as $category)
									<option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}</option>
								@endforeach
							</select>
							@error('category')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
						</div>
						<div>
							<label for="quantity" class="mb-2 block text-sm font-medium text-slate-200">Quantity</label>
							<input id="quantity" name="quantity" type="number" min="1" value="{{ old('quantity', 1) }}" required class="w-full rounded-2xl border border-slate-700 bg-slate-900/90 px-4 py-3 text-sm text-white focus:border-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/30">
							@error('quantity')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
						</div>
					</div>

					<div>
						<label for="expiration_date" class="mb-2 block text-sm font-medium text-slate-200">Expiration date</label>
						<input id="expiration_date" name="expiration_date" type="date" value="{{ old('expiration_date') }}" required class="w-full rounded-2xl border border-slate-700 bg-slate-900/90 px-4 py-3 text-sm text-white focus:border-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/30">
						@error('expiration_date')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
					</div>
			</div>
			<button type="submit" class="mt-7 w-full rounded-2xl bg-emerald-500 px-4 py-3 text-sm font-semibold text-slate-950 transition hover:bg-emerald-400">Add to fridge</button>
		</form>
	</div>
</x-layout>
