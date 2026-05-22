@props(['route', 'label', 'count', 'color' => 'text-gray-500'])

<a href="{{ route($route) }}" class="bg-white rounded-xl border border-gray-100 p-5 flex flex-col gap-3 hover:border-gray-300 hover:bg-gray-50 transition group">
    <div class="{{ $color }}">
        {{ $icon }}
    </div>
    <div>
        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide">{{ $label }}</p>
        <p class="text-3xl font-medium text-gray-900 mt-1">{{ $count }}</p>
    </div>
</a>
