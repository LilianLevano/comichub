@if(auth()->user()?->is_read_only)
    <div @class([
        'text-sm text-center px-4 py-2',
        'bg-red-100 text-red-800 font-semibold' => session('read_only'),
        'bg-yellow-100 text-yellow-800' => ! session('read_only'),
    ])>
        {{ session('read_only', 'Read-only test account: you can look around, but changes are not saved.') }}
    </div>
@endif
