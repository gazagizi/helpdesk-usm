@extends('layouts.app')
@section('content')
<p class="back-link"><a href="{{ route('tickets.index') }}">&larr; Kembali</a></p>
<article class="card">
  <div class="detail-head">
    <h1>{{ $ticket->title }}</h1>
    <span class="stub-inline">TIKET #{{ $ticket->id }}</span>
  </div>
  <dl class="detail">
    <div><dt>Kategori</dt><dd>{{ $ticket->category->name }}</dd></div>
    <div><dt>Prioritas</dt><dd><span class="prio prio-{{ $ticket->priority }}">{{ $ticket->priority }}</span></dd></div>
    <div><dt>Status</dt><dd>@include('tickets._status-badge')</dd></div>
  </dl>
  <p class="description">{{ $ticket->description }}</p>
  <div class="actions">
    <a class="btn btn-primary" href="{{ route('tickets.edit', $ticket) }}">Edit</a>
    <form method="post" action="{{ route('tickets.destroy', $ticket) }}"
          onsubmit="return confirm('Hapus tiket ini?')">
      @csrf
      @method('DELETE')
      <button type="submit" class="btn-danger">Hapus</button>
    </form>
  </div>
</article>
@endsection
