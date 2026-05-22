@props([
    'name',
    'label',
    'value'=>''
])

<div class="flex flex-col gap-1.5">
    <label for="{{$name}}" class="text-sm font-medium text-gray-700">{{$label}}</label>
    <input type="password" id="{{$name}}" name="{{$name}}"

           {{ $attributes->merge(['class' => 'border border-black/10 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400']) }}

           placeholder="••••••••"/>
    @error($name)
    <span class="text-red-500 text-xs">{{ $message }}</span>
    @enderror
</div>
