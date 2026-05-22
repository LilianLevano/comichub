<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Stats Grid --}}
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">

                <a href="{{ route('admin.users.index') }}" class="bg-white rounded-xl border border-gray-100 p-5 flex flex-col gap-3 hover:border-gray-300 hover:bg-gray-50 transition group">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H4v-2a4 4 0 015-3.87m6-4.13a4 4 0 10-8 0 4 4 0 008 0zm6 0a3 3 0 10-6 0 3 3 0 006 0z"/></svg>
                    <div>
                        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide">Users</p>
                        <p class="text-3xl font-medium text-gray-900 mt-1">{{ $usersCount }}</p>
                    </div>
                </a>

                <a href="{{ route('admin.comics.index') }}" class="bg-white rounded-xl border border-gray-100 p-5 flex flex-col gap-3 hover:border-gray-300 hover:bg-gray-50 transition group">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    <div>
                        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide">Comics</p>
                        <p class="text-3xl font-medium text-gray-900 mt-1">{{ $comicsCount }}</p>
                    </div>
                </a>

                <a href="{{ route('admin.categories.index') }}" class="bg-white rounded-xl border border-gray-100 p-5 flex flex-col gap-3 hover:border-gray-300 hover:bg-gray-50 transition group">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-5 5a2 2 0 01-2.828 0l-7-7A2 2 0 013 9.757V5a2 2 0 012-2z"/></svg>
                    <div>
                        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide">Categories</p>
                        <p class="text-3xl font-medium text-gray-900 mt-1">{{ $categoriesCount }}</p>
                    </div>
                </a>

                <a href="{{ route('admin.faqs.index') }}" class="bg-white rounded-xl border border-gray-100 p-5 flex flex-col gap-3 hover:border-gray-300 hover:bg-gray-50 transition group">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-violet-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div>
                        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide">FAQs</p>
                        <p class="text-3xl font-medium text-gray-900 mt-1">{{ $faqsCount }}</p>
                    </div>
                </a>

                <a href="{{ route('admin.tags.index') }}" class="bg-white rounded-xl border border-gray-100 p-5 flex flex-col gap-3 hover:border-gray-300 hover:bg-gray-50 transition group">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M3 7l9-4 9 4-9 4-9-4zm0 5l9 4 9-4M3 17l9 4 9-4"/></svg>
                    <div>
                        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide">Tags</p>
                        <p class="text-3xl font-medium text-gray-900 mt-1">{{ $tagsCount }}</p>
                    </div>
                </a>





            </div>

            {{-- Quick Actions --}}
            <div class="bg-white rounded-xl border border-gray-100 p-6">
                <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-4">Quick actions</p>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">

                    <a href="{{ route('admin.comics.create') }}" class="flex items-center gap-3 bg-gray-50 border border-gray-100 rounded-lg px-4 py-2.5 text-sm text-gray-700 hover:border-gray-300 hover:bg-white transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        Add new comic
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 ml-auto text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>

                    <a href="{{ route('admin.users.create') }}" class="flex items-center gap-3 bg-gray-50 border border-gray-100 rounded-lg px-4 py-2.5 text-sm text-gray-700 hover:border-gray-300 hover:bg-white transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                        Create user
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 ml-auto text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>

                    <a href="{{ route('admin.categories.create') }}" class="flex items-center gap-3 bg-gray-50 border border-gray-100 rounded-lg px-4 py-2.5 text-sm text-gray-700 hover:border-gray-300 hover:bg-white transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
                        New category
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 ml-auto text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>

                    <a href="{{ route('admin.faqs.create') }}" class="flex items-center gap-3 bg-gray-50 border border-gray-100 rounded-lg px-4 py-2.5 text-sm text-gray-700 hover:border-gray-300 hover:bg-white transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        New FAQ entry
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 ml-auto text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>

                    <a href="{{ route('admin.tags.create') }}" class="flex items-center gap-3 bg-gray-50 border border-gray-100 rounded-lg px-4 py-2.5 text-sm text-gray-700 hover:border-gray-300 hover:bg-white transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        New tag
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 ml-auto text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>




                </div>
            </div>

        </div>
    </div>
</x-app-layout>
