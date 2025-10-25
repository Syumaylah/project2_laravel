<!DOCTYPE html>
<html>
<head>
    <title>About</title>
</head>
<body>
    <h1>Tentang Website</h1>
    <p>Website ini dibuat untuk mempelajari dasar framework Laravel seperti routing dan blade templating tanpa menggunakan database.</p>

    <nav>
        <a href="{{ url('/') }}">Home</a> |
        <a href="{{ url('/profile') }}">Profile</a>
    </nav>
</body>
</html>
