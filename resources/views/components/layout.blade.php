<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>InkFlow</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>

<body>

    <div class="page-wrapper">

        <header>
            <x-navbar/>
        </header>

        <main class="main-content">
            {{ $slot }}
        </main>

        <footer>
            <x-footer/>
        </footer>

    </div>

</body>
</html>