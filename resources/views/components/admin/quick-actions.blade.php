@props(['route', 'label'])

<a href="{{ route($route) }}" class="flex items-center gap-3 bg-gray-50 border border-gray-100 rounded-lg px-4 py-2.5 text-sm text-gray-700 hover:border-gray-300 hover:bg-white transition">
    <div class="w-4 h-4 text-gray-400">
        {{ $icon }}
    </div>
    {{ $label }}
    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 ml-auto text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
    </svg>
</a>
