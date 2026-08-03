<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') | Smart Bakery</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100">

    @include('layouts.sidebar')

    <div class="ml-72 min-h-screen flex flex-col">

        @include('layouts.header')

        <main class="flex-1 p-8">
            @yield('content')
        </main>

    </div>

</body>

</html>