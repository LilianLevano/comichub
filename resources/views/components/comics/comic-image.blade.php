@props([
    'path' => null,
    'title',
    'w'=>288,
    'h'=>445,
])

@if($path)
    <img src="{{ asset('storage/' . $path) }}" alt="{{ $title }}" class="w-[{{$w}}px] h-[{{$h}}px] object-cover rounded-xl">
@else
    <img src="{{ asset('storage/dummy-image.jpg') }}" alt="{{ $title }}" class="w-[{{$w}}px] h-[{{$h}}px] object-cover rounded-xl">
@endif

