<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><title>Profil Pelapor</title></head>
<body>
  <h1>Profil pelapor</h1>
  <p>Nama: {{ $pelapor['nama'] }}</p>
  <p>Program studi: {{ $pelapor['prodi'] }}</p>

  <h2>Jenis masalah TI yang pernah dilaporkan</h2>
  <ul>
    @foreach ($masalah as $item)
      <li>{{ $item }}</li>
    @endforeach
  </ul>

  <p><a href="{{ route('tickets.index') }}">Lihat daftar tiket</a></p>
</body>
</html>
