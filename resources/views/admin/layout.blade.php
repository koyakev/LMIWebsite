<!DOCTYPE html>
<html>
    <head>
        <title>@yield('title')</title>
    </head>
    <body>
        <nav>
            <ul>
                <li><a href="{{ route('admin_careers') }}">Careers</a></li>
                <li><a href="{{ route('admin_posts') }}">Posts</a></li>
                <li><a href="{{ route('admin_messages') }}">Messages</a></li>
                <li><a href="{{ route('logout') }}">Logout</a></li>
            </ul>
        </nav>
        @yield('content')
    </body>
</html>