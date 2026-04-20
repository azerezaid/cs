<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    @auth
    <x-header></x-header>

    <main>
        <div class="container-fluid py-2">
            @yield('content')
        </div>
    </main>

    @else
    <div class="container-fluid">
        @yield('content')
    </div>
    @endauth

</body>

</html>