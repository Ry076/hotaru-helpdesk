<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Hotaru Helpdesk')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="dashboard-body">

    <div class="dashboard-layout">

        <!-- SIDEBAR -->
        @include('partials.sidebar')

        <!-- MAIN CONTENT -->
        <main class="main-content">

            <!-- NAVBAR -->
            @include('partials.navbar')

            <!-- PAGE CONTENT -->
            @yield('content')

        </main>

    </div>

    @stack('scripts')

</body>
</html>