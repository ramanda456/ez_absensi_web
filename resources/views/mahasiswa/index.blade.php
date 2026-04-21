<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
</head>
<body>

<h1>DATA MAHASISWA</h1>

<a href="/mahasiswa/create">+ Tambah Mahasiswa</a>

<br><br>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>NIM</th>
        <th>Jurusan</th>
        <th>Kelas</th>
        <th>Aksi</th>
    </tr>

    @php $no = 1; @endphp

    @foreach($mahasiswas as $m)
    <tr>
        <td>{{ $no++ }}</td>
        <td>{{ $m->nama }}</td>
        <td>{{ $m->nim }}</td>
        <td>{{ $m->jurusan }}</td>
        <td>{{ $m->kelas }}</td>
        <td>
            <a href="/mahasiswa/{{ $m->id }}/edit">Edit</a>

            <form action="/mahasiswa/{{ $m->id }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')

                <button type="submit" onclick="return confirm('Yakin hapus data ini?')">
                    Hapus
                </button>
            </form>
        </td>
    </tr>
    @endforeach

</table>

</body>
</html>