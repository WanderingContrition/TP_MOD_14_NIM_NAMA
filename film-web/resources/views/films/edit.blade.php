<!DOCTYPE html>
<html>
<head>
    <title>Edit Film</title>
</head>
<body>

<h2>Edit Film</h2>
<form action="/films/{{ $film['id'] }}" method="POST">
    @csrf
    <input type="text" name="nama" value="{{ $film['nama'] }}"><br>
    <textarea name="deskripsi">{{ $film['deskripsi'] }}</textarea><br>
    <input type="date" name="tanggal_rilis" value="{{ $film['tanggal_rilis'] }}"><br>
    <input type="number" step="0.1" name="rating" value="{{ $film['rating'] }}"><br>
    <button type="submit">Update</button>
</form>

</body>
</html>
