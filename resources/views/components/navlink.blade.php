@props(['active' => false])

<a
    class="rounded-md px-3 py-2 text-sm font-medium transition
    {{ $active ? 'border border-sky-500/30 bg-sky-500/15 text-sky-300' : 'text-[#CBD5E1] hover:bg-[#273549] hover:text-[#F8FAFC]' }}"
    {{ $attributes }}
>
    {{ $slot }}
</a>
