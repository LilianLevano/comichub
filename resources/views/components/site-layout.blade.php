<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{$title ?? 'ComicHub'}}</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>

    <link rel="icon" type="image/png" href="{{ asset('storage/logo.png') }}">
</head>


<body class="">

    <x-site-layout-navigation/>
    <x-read-only-notice/>

    <main class="mt-10 mb-[30%]">

        <div class="flex justify-center my-10">
            <h1 class="text-4xl font-bold tracking-tight text-gray-800 border-b-4 border-blue-400 pb-2 max-w-[60%] text-center break-words">{{ $title }}</h1>
        </div>

        {{$slot}}
    </main>

    <x-site-layout-footer/>

</body>
</html>
