<!DOCTYPE html>
<html lang="{{ str_replace(search: '_', replace: '-', subject: app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config(key: 'app.name', default: 'Laravel') }}</title>

    @stack('styles')
</head>
<body class="min-vh-100 bg-light">

    @yield('content')

    @stack('scripts')
</body>
</html>
