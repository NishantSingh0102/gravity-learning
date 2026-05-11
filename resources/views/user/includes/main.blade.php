<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
        @stack('title')
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"rel="stylesheet">
     </head>
    <body class="dark-mode">

    {{-- <body> --}}
        @include('user.includes.navbar')
        @yield('content')
        @include('user.includes.footer')
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js">
        </script>
    </body>
</html>