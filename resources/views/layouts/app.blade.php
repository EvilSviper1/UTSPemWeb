<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'UTS Pem Web' }}</title>
    <link rel="stylesheet" href="{{ asset('css/members.css') }}">
</head>
<body>
    @include('components.header')

    <main class="page-shell">
        @include('components.alert')
        @yield('content')
    </main>

    @include('components.footer')
</body>
</html>
