<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/css/app.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
</head>
<body class="bg-white flex flex-col min-h-screen">
    <header>
        @include('partials.nav')
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer>
        @include('partials.footer')
    </footer>
    
</body>
</html>