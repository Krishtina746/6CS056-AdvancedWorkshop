
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Training Institute' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-gray-50">
    <x-navbar />

    <main class="flex w-full flex-1 flex-col px-4 py-6 sm:px-6 lg:mx-auto lg:max-w-7xl lg:px-8">
        <x-alert />

        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>
