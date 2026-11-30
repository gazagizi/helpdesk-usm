@extends('layouts.app')
@section('content')
<h1>{{ $ticket->title }}</h1>
<dl>
  <dt>Kategori</dt><dd>{{ $ticket->category->name }}</dd>
  <dt>Prioritas</dt><dd>{{ $ticket->priority }}</dd>
  <dt>Status</dt><dd>@include('tickets._status-badge')</dd>
</dl>
<p style="white-space:pre-wrap">{{ $ticket->description }}</p>
<a href="{{ route('tickets.edit', $ticket) }}">Edit</a>
<form method="post" action="{{ route('tickets.destroy', $ticket) }}"
      onsubmit="return confirm('Hapus tiket ini?')">
  @csrf
  @method('DELETE')
  <button type="submit">Hapus</button>
</form>
<a href="{{ route('tickets.index') }}">Kembali</a>
@endsection
