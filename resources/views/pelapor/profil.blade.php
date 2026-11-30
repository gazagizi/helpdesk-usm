@extends('layouts.app')
@section('content')
<div class="card form-card">
  <h1>Profil pelapor</h1>
  <dl class="detail">
    <div><dt>Nama</dt><dd>{{ $pelapor['nama'] }}</dd></div>
    <div><dt>Program studi</dt><dd>{{ $pelapor['prodi'] }}</dd></div>
  </dl>

  <h2>Jenis masalah TI yang pernah dilaporkan</h2>
  <ul class="panel-list">
    @foreach ($masalah as $item)
      <li>{{ $item }}</li>
    @endforeach
  </ul>

  <div class="actions"><a class="btn" href="{{ route('tickets.index') }}">Lihat daftar tiket</a></div>
</div>
@endsection
