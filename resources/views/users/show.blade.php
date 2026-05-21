<x-site-layout :title="$user->name">
    <div class="w-[90%] max-w-2xl mx-auto mt-10 flex flex-col gap-6">

        {{-- Card --}}
        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">

            {{-- Banner --}}
            <div class="h-28 bg-gradient-to-br from-gray-100 to-gray-200"></div>

            {{-- Avatar + Name --}}
            <div class="px-8 pb-8">
                <div class="-mt-10 mb-4 flex items-end justify-between">
                    <div class="w-20 h-20 rounded-2xl border-4 border-white shadow-md bg-gray-100 overflow-hidden flex items-center justify-center text-gray-500 font-bold text-2xl">
                        <x-user.show-avatar-user :user="$user" h="20" w="20"/>
                    </div>
                </div>

                <h1 class="text-2xl font-semibold text-gray-900 flex items-center gap-2">
                    {{ $user->name }}
                    @if($user->is_admin)
                        <span class="text-xs bg-gray-900 text-white rounded-full px-2 py-0.5 font-medium">admin</span>
                    @endif
                </h1>

                @if($user->birthday)
                    <p class="text-xs text-gray-400 flex items-center gap-1 mt-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                        </svg>
                        {{ \Carbon\Carbon::parse($user->birthday)->format('d M Y') }}
                    </p>
                @endif

                @if($user->bio)
                    <div class="mt-6 border-t border-gray-100 pt-6">
                        <p class="text-xs font-medium text-gray-400 uppercase tracking-widest mb-2">Bio</p>
                        <p class="text-gray-700 leading-relaxed">{{ $user->bio }}</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Comics --}}
        @if($user->comics->isNotEmpty())
            <div class="w-full">
                <h3 class="text-sm font-semibold text-gray-500 mb-3">Comics by {{ $user->name }}</h3>
                <div class="flex flex-col gap-3">
                    @foreach($user->comics as $comic)
                        <a href="{{ route('comics.show', $comic) }}" class="bg-white rounded-xl border border-black/10 shadow-sm p-4 flex items-center gap-4 hover:shadow-md transition">

                            <x-comics.comic-image path="{{$comic->image_path}}" title="{{$comic->title}}" w="64" h="96"/>

                            <div class="flex flex-col gap-2">
                                <p class="font-semibold text-gray-800 text-sm">{{ $comic->title }}</p>
                                <div class="flex flex-wrap gap-1">
                                    @foreach($comic->tags as $tag)
                                        <span class="bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded-md">{{ $tag->name }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <x-buttons.back-button/>
    </div>
</x-site-layout>
