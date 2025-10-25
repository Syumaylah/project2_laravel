<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
</head>
<body>
    <h1>Profile</h1>
    <p>Halo, <strong>{{ $name ? $name : 'Tamu' }}</strong>!</p>

    <nav>
        <a href="{{ url('/') }}">Home</a> |
        <a href="{{ url('/about') }}">About</a>
    </nav>
</body>
</html>
