{{-- resources/views/components/slide-over.blade.php --}}
@props(['id', 'title' => ''])

<div
    x-data="{ open: false }"
    x-init="
        window.addEventListener('popstate', () => { open = false });
    "
    @open-panel-{{ $id }}.window="
        open = true;
        history.pushState({ panel: '{{ $id }}' }, '');
    "
    @click.outside="open = false"
>
    {{-- Overlay --}}
    <div
        x-show="open"
        x-transition.opacity
        @click="open = false; history.back()"
        class="fixed inset-0 bg-black/50 z-40"
    ></div>

    {{-- Panneau --}}
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="fixed right-0 top-0 h-full w-80 bg-white shadow-xl z-50 p-4"
    >
        <div class="flex justify-between items-center mb-4">
            <h2 class="font-bold text-lg">{{ $title }}</h2>
            <button @click="open = false; history.back()">✕</button>
        </div>

        {{ $slot }}
    </div>
</div>
