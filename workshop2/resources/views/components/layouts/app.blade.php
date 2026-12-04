<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <title>{{ $title ?? 'Workshop 2' }}</title>
</head>
<body>
    <x-navbar />

    <main class="container mx-auto py-6">
        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>
