<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PRAK601</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-blue-50/30 text-gray-800 antialiased">

<nav class="bg-blue-100 shadow-sm border-b border-blue-200">
    <div class="container mx-auto px-6 h-16 relative flex items-center justify-center">
        <div class="space-x-10">
            <a href="{{ route('beranda') }}" class="text-blue-500 font-semibold hover:text-blue-600 hover:font-bold transition-all duration-300">Beranda</a>
            <a href="{{ route('profil') }}" class="text-blue-500 font-semibold hover:text-blue-600 hover:font-bold transition-all duration-300">Profil</a>
        </div>

    </div>
</nav>

<main class="container mx-auto px-6 py-12">
    @yield('content')
</main>

</body>
</html>
