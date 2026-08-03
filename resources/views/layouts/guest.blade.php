<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SmartBakery</title>

    @vite(['resources/css/app.css','resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>

        body{
            font-family:'Poppins',sans-serif;
        }

        .bg-bakery{
            background:url('https://images.unsplash.com/photo-1509440159596-0249088772ff?q=80&w=1920&auto=format&fit=crop') center center;
            background-size:cover;
            background-repeat:no-repeat;
        }

        .overlay{
            background:rgba(0,0,0,.45);
        }

        .glass{
            backdrop-filter:blur(12px);
            background:rgba(255,255,255,.93);
        }

    </style>

</head>

<body class="bg-bakery min-h-screen">

<div class="overlay min-h-screen flex items-center justify-center p-5">

<div class="glass fade w-full max-w-md rounded-3xl shadow-2xl p-8">
        {{ $slot }}

    </div>

</div>

</body>
</html>