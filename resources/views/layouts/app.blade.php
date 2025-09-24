<!DOCTYPE html>
<html>
<head>
    <title>My App - @yield('title','Authentication System')</title>


    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Custom Font -->
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">


    <!-- Page specific CSS -->
    @stack('styles')
</head>
<body>
    @include('partials.header') <!-- Common header -->

    <div class="content">
        @yield('content')
    </div>

    {{-- @include('partials.footer') <!-- Common footer --> --}}


    @stack('scripts')

</body>
</html>
