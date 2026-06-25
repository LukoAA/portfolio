<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'My Portfolio')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900">
    <nav class="flex gap-6 px-8 py-4 bg-gray-900">
        <a href="/" class="text-white hover:underline">Home</a>
        <a href="/about" class="text-white hover:underline">About</a>
        <a href="/projects" class="text-white hover:underline">Projects</a>
        <a href="/contact" class="text-white hover:underline">Contact</a>
    </nav>

    <main class="max-w-3xl mx-auto px-8 py-12 leading-relaxed">
        @yield('content')
    </main>

    <footer class="text-center py-8 text-gray-500">
        <p>&copy; {{ date('Y') }} Your Name</p>
    </footer>
</body>
</html>