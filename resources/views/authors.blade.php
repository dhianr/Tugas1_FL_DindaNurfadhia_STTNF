<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>authors</title>
</head>
<body>
    <h1>Daftar Author</h1>

    @foreach ($authors as $item)
    <ul>
        <li>ID: {{ $item ['id'] }}</li>
        <li>Nama Author: {{ $item ['name'] }}</li>
        <li>Deskripsi: {{ $item ['bio'] }}</li>
    </ul>
    
    @endforeach
</body>
</html>