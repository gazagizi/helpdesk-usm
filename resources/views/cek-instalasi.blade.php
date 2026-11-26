<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cek instalasi</title>
</head>
<body>
    <h1>Laravel berhasil dijalankan</h1>
    <p>Aplikasi: {{ $namaAplikasi }}</p>
    <p>Versi PHP: {{ $versiPhp }}</p>
    <p>Nama: {{ $nama }}</p>
    <p>Kelas: {{ $kelas }}</p>
    <p>Alat yang sudah berhasil dipasang:</p>
    <ul>
        @foreach ($alat as $item)
            <li>{{ $item }}</li>
        @endforeach
    </ul>
    <p>Siap mengikuti praktikum Pemrograman Framework.</p>
</body>
</html>
