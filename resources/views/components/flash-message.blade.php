@if(session('success'))
    <div class="bg-green-100 text-green-800 text-sm px-4 py-3 rounded-lg mb-4">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="bg-red-100 text-red-800 text-sm px-4 py-3 rounded-lg mb-4">
        {{ session('error') }} <p>Try again while being logged to an account with admin rights.</p>
    </div>
@endif
