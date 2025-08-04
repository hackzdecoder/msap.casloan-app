<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>{{ config('app.name', 'Laravel') }}</title>

    @include('layouts.extensions.stylesheets')
    
</head>
<body class="bg-default">
    <div id="app">

        @auth()
            @include('layouts.extensions.sidebar')
        @endauth        

        <main class="main-content py-4">
            @auth()
                @include('layouts.extensions.navbar')
            @endauth
            @yield('content')
        </main>
        
    </div>
</body>

    @include('layouts.extensions.scripts')
    
</html>
