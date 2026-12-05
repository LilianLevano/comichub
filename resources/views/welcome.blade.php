<x-site-layout>
    <div class="flex flex-col max-w-[1500px] mx-auto gap-10">
        <x-flash-message/>
        {{-- Hero --}}
        <div class="flex flex-col items-center text-center gap-4 py-12 px-6">
            <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">Welcome to <span class="text-blue-400">ComicHub</span></h1>
            <p class="text-gray-500 max-w-xl text-base leading-relaxed">
                ComicHub is the place to discover, share and discuss your favorite comics.
                Browse the latest publications, explore categories, and connect with other comic lovers.
            </p>
            @guest
                <div class="flex gap-3 mt-2">
                    <a href="{{ route('register') }}" class="bg-gray-900 text-white text-sm px-5 py-2.5 rounded-xl hover:bg-gray-700 transition">Get started</a>
                    <a href="{{ route('login') }}" class="border border-gray-300 text-gray-700 text-sm px-5 py-2.5 rounded-xl hover:bg-gray-50 transition">Sign in</a>
                </div>
            @endguest
        </div>

        <button @click="$dispatch('open-panel-favorites')">
            ❤️ Favoris
        </button>

        <x-slide-over id="favorites" title="Mes favoris">

                <div>hey test</div>

        </x-slide-over>

        {{-- Latest + Categories --}}
        <div class="flex justify-center gap-10 ">

            <div class="flex flex-col items-center">
                <h1 class="text-2xl font-bold tracking-tight text-gray-800 border-b-4 border-blue-400 pb-2">Latest Publication</h1>

                <div class="flex flex-col gap-8 w-[100%] max-w-xl mx-auto mt-8">
                    @if($comic)
                    <div class="bg-white rounded-2xl shadow-md border border-black/10 p-6 flex flex-col items-center gap-6 group">
                        <x-comics.comic-image path="{{ $comic->image_path }}" title="{{ $comic->title }}"/>
                        <div class="flex flex-col gap-2 flex-1 max-w-5xl px-4">
                            <h2 class="text-xl font-bold group-hover:cursor-pointer group-hover:text-blue-400 transition-all duration-300">
                                <a href="/comics/{{ $comic->id }}">{{ $comic->title }}</a>
                            </h2>
                            <p class="text-gray-500 text-sm max-w-xs truncate">{{ $comic->description }}</p>
                            <x-comics.comic-extra-information
                                author="{{ $comic->author }}"
                                :category_id="$comic->category?->id"
                                :category_name="$comic->category?->name"
                                release_date="{{ $comic->release_date }}"
                                user_name="{{ $comic->user->name }}"
                                user_id="{{ $comic->user->id }}"
                                created_at="{{ $comic->created_at->format('F j, Y') }}"
                            />
                            <x-comics.comic-tags :tags="$comic->tags" />
                            <x-comics.show-likes-comic :comic="$comic" />
                        </div>
                    </div>
                    @else
                    <div class="bg-white rounded-2xl shadow-md border border-black/10 p-6 text-center text-gray-500">
                        No comics have been published yet.
                    </div>
                    @endif
                </div>
            </div>

            <div class="flex flex-col items-center">
                <h1 class="text-2xl font-bold tracking-tight text-gray-800 border-b-4 border-blue-400 pb-2">Popular categories</h1>

                <div class="flex flex-col gap-8 w-[100%] mx-auto mt-8 h-[100%]">
                    <ol class="bg-white rounded-2xl shadow-md border border-black/10 p-6 flex flex-col gap-4 h-full">
                        @foreach($topCategories as $category)
                            <li class="w-full">
                                <a href="/categories/{{ $category->id }}" class="flex items-center justify-between bg-gray-50 hover:bg-blue-50 border border-black/5 rounded-xl px-4 py-3 transition-all duration-300 hover:scale-[1.02] hover:shadow-md group">
                                    <span class="font-semibold text-gray-800 group-hover:text-blue-500 pr-4">{{ $loop->iteration }}. {{ $category->name }}</span>
                                    <span class="text-sm bg-blue-100 text-blue-600 px-3 py-1 rounded-full font-medium">{{ $category->comics_count }} comics</span>
                                </a>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>

        </div>
    </div>
</x-site-layout>
