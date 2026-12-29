<!-- <!DOCTYPE html>
<html>
<head>
    <title>Shuttle Bus Management</title>
</head>
<body>

<h2>Shuttle Bus Management System</h2>

@if(auth()->check())
    <p>Welcome, {{ auth()->user()->name }}</p>
    <a href="/logout">Logout</a>
@endif

<hr>

@yield('content')

</body>
</html> -->
