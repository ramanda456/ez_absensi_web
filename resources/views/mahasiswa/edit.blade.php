<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
</head>
<body>

<h1>EDIT MAHASISWA</h1>

<form action="/mahasiswa/{{ $mahasiswa->id }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="nama" value="{{ $mahasiswa->nama }}"><br><br>
    <input type="text" name="nim" value="{{ $mahasiswa->nim }}"><br><br>
    <input type="text" name="jurusan" value="{{ $mahasiswa->jurusan }}"><br><br>
    <input type="text" name="kelas" value="{{ $mahasiswa->kelas }}"><br><br>

    <button type="submit">Update</button>
</form>

<br>
<a href="/mahasiswa">Kembali</a>

</body>
</html>