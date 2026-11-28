<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'UTS Pem Web' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-vh-100 d-flex flex-column bg-white">
    @include('components.header')

    <main class="flex-grow-1">
        <div class="container py-4">
            @include('components.alert')
            @yield('content')
        </div>
    </main>

    @include('components.footer')
</body>
</html>
