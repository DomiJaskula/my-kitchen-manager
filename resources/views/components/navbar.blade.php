<nav class="sticky top-0 z-30 h-14 border-b border-[#26334D] bg-[#131C31]">
    <div class="mx-auto flex h-full max-w-[1440px] items-center justify-between gap-6 px-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="shrink-0 text-sm font-semibold tracking-tight text-[#F8FAFC]">
            My Kitchen
        </a>

        <div class="flex min-w-0 items-center gap-1 overflow-x-auto">
            <x-navlink href="{{ route('home') }}" :active="request()->routeIs('home')">Home</x-navlink>
            <x-navlink href="{{ route('fridge.index') }}" :active="request()->routeIs('fridge.*')">My fridge</x-navlink>
            <x-navlink href="{{ route('recipes.index') }}" :active="request()->routeIs('recipes.*')">Recipes</x-navlink>
            <x-navlink href="{{ route('schedules.index') }}" :active="request()->routeIs('schedules.*')">Meal plan</x-navlink>
        </div>
    </div>
</nav>
