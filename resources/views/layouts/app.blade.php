<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- The title will be dynamic based on the page --}}
    <title>@yield('title', 'Perpustakaan')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    {{-- We will create a public/css/style.css file for your styles --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="d-flex" id="wrapper">
        {{-- We will include the sidebar here --}}
        @include('layouts.partials.sidebar')

        <!-- Page Content -->
        <div id="page-content-wrapper">
            <div class="container-fluid py-4">
                {{-- This is where the specific content of each page will go --}}
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    {{-- This section is for page-specific JavaScript --}}
    @stack('scripts')
</body>
</html>
