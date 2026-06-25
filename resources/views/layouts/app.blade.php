<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'My Portfolio')</title>

    <style>
        * { margin: 0; box-sizing: border-box; }
        body { font-family: system-ui, sans-serif; line-height: 1.6; color: #1a1a1a; }
        nav { display: flex; gap: 1.5rem; padding: 1rem 2rem; background: #1a1a1a; }
        nav a { color: #fff; text-decoration: none; }
        nav a:hover { text-decoration: underline; }
        main { max-width: 800px; margin: 0 auto; padding: 3rem 2rem; }
        footer { text-align: center; padding: 2rem; color: #777; }
    </style>
</head>
<body>
    <nav>
        <a href="/">Home</a>
        <a href="/about">About</a>
        <a href="/projects">Projects</a>
        <a href="/contact">Contact</a>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>&copy; {{ date('Y') }} Your Name</p>
    </footer>
</body>
</html>