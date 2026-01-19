<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cokubi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white">

    {{-- NAVBAR GLOBAL --}}
    @include('partials.navbar')

    {{-- ISI HALAMAN --}}
    <main>
        @yield('content')
    </main>

</body>
</html>
