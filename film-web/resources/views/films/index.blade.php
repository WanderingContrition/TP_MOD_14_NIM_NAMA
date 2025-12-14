<!DOCTYPE html>
<html>
<head>
    <title>CRUD Film</title>
</head>
<body>

<h2>Tambah Film</h2>
<form action="/films" method="POST">
    @csrf
    <input type="text" name="nama" placeholder="Nama Film"><br>
    <textarea name="deskripsi" placeholder="Deskripsi"></textarea><br>
    <input type="date" name="tanggal_rilis"><br>
    <input type="number" step="0.1" name="rating" placeholder="Rating"><br>
    <button type="submit">Simpan</button>
</form>

<hr>

<h2>Daftar Film</h2>
<table border="1">
    <tr>
        <th>Nama</th>
        <th>Rating</th>
        <th>Aksi</th>
    </tr>

    @foreach($films as $film)
    <tr>
        <td>{{ $film['nama'] }}</td>
        <td>{{ $film['rating'] }}</td>
        <td>
            <a href="/films/{{ $film['id'] }}/edit">Edit</a> |
            <a href="/films/{{ $film['id'] }}/delete">Delete</a>
        </td>
    </tr>
    @endforeach
</table>

</body>
</html>
