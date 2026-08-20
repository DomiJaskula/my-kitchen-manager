<nav class="bg-gray-800 shadow-sm rounded-md w-full mb-24">
    <div class="mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 justify-between items-center">
            <div class="flex items-center">
                <!-- Logo -->
                <a href="{{ route('home') }}">
                    <div class="ml-2 lg:ml-0 shrink-0 text-xl font-bold text-white">
                        MY KITCHEN
                    </div>
                </a>
            </div>

            <div class="hidden lg:flex items-center space-x-4">
                <x-navlink href="{{ route('home') }}" :active="request()->routeIs('home')">Home</x-navlink>
                <x-navlink href="{{ route('fridge.index') }}" :active="request()->routeIs('fridge.index')">My Fridge</x-navlink>
                <x-navlink href="{{ route('recipes.index') }}" :active="request()->routeIs('recipes.index')">Recipes</x-navlink>
                <x-navlink href="{{ route('schedules.index') }}" :active="request()->routeIs('schedules.index')">Schedule</x-navlink>
            </div>

            <div class="flex items-center">
                <input type="text" placeholder="Search.." class="block w-full lg:w-50 rounded-md border-0 bg-gray-700 py-1.5 px-3 text-white ring-1 ring-inset ring-gray-600 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-500 sm:text-sm sm:leading-6">
            </div>
        </div>
    </div>
</nav>
