<!DOCTYPE html>
<html>
    <head>
        <title>@yield('title')</title>
    </head>
    <body>
        @include('user.navbar')

        @yield('content')
    </body>
</html>