@extends('layouts.app')
@section('content')
<h1>{{ $ticket->title }}</h1>
<dl>
  <dt>Kategori</dt><dd>{{ $ticket->category->name }}</dd>
  <dt>Prioritas</dt><dd>{{ $ticket->priority }}</dd>
  <dt>Status</dt><dd>{{ $ticket->status }}</dd>
</dl>
<p style="white-space:pre-wrap">{{ $ticket->description }}</p>
<a href="{{ route('tickets.index') }}">Kembali</a>
@endsection
