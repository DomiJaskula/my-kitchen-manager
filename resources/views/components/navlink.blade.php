@props(['active' => false])

<a
class="px-3 py-2 rounded-md text-sm font-medium
    {{ $active ? 'text-white bg-gray-900' : 'text-gray-300 hover:bg-gray-700 hover:text-white'}}"
{{ $attributes }}
>
{{ $slot }}
</a>
