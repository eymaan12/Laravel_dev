<!DOCTYPE html>
<html>
<head>
    <title>Home Page</title>
</head>
<body>
    <nav>
        <a href="/">Home</a> | 
        <a href="/about">About Us</a>
    </nav>

    <h1>Welcome, {{ $name }}!</h1>
    <p>This is your first multi-page Laravel site.</p>

    <h3>Skills List:</h3>
    <ul>
        @foreach($skills as $skill)
            <li>{{ $skill }}</li>
        @endforeach
    </ul>
</body>
</html>