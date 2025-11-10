<!DOCTYPE html>
<html>
<head>
    <title>Daftar Penulis</title>
</head>
<body>
    <h1>Daftar Penulis</h1>

    @foreach ($authors as $author)
        <ul>
            <li><strong>{{ $author->name }}</strong></li>
            <li>{{ $author->bio }}</li>
            <li>Tanggal lahir: {{ $author->birth_date }}</li>
        </ul>
    @endforeach
</body>
</html>
