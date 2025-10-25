<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
</head>
<body>
    <h1>Selamat Datang</h1>
    <p>Halo, <strong>{{ $nama }}</strong>!</p>

    <h3>Hobi Saya:</h3>
    <ul>
        @foreach($hobbies as $h)
            <li>{{ $h }}</li>
        @endforeach
    </ul>

    <nav>
        <a href="{{ url('/about') }}">About</a> |
        <a href="{{ url('/profile') }}">Profile</a>
    </nav>
</body>
</html>
