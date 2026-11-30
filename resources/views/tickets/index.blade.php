@extends('layouts.app')
@section('content')
<div class="page-head">
  <div>
    <h1>Daftar tiket</h1>
    <p>Jumlah hasil: {{ $tickets->total() }} tiket &middot; Kategori terpilih: {{ $selectedCategory?->name ?? 'Semua kategori' }}</p>
  </div>
  <a class="btn btn-primary" href="{{ route('tickets.create') }}">+ Buat tiket</a>
</div>

<h2 class="section-title">Ringkasan status</h2>
<p class="section-note">Dihitung dari seluruh hasil pencarian dan filter, bukan hanya baris di halaman ini.</p>
<section class="summary" aria-label="Ringkasan status">
  @foreach(\App\Models\Ticket::STATUS_LABELS as $status => $label)
  <div class="stat stat-{{ $status }}"><b>{{ $summary[$status] ?? 0 }}</b><span class="badge badge-{{ $status }}">{{ $label }}</span></div>
  @endforeach
</section>

<form method="get" action="{{ route('tickets.index') }}" class="card filters">
  <label>Cari judul <input name="q" value="{{ $q }}" maxlength="120" placeholder="contoh: wi-fi, proyektor"></label>
  <label>Kategori
    <select name="category_id">
      <option value="">Semua kategori</option>
      @foreach($categories as $category)
      <option value="{{ $category->id }}" @selected($selectedCategory?->id === $category->id)>
        {{ $category->name }}
      </option>
      @endforeach
    </select>
  </label>
  <button>Terapkan</button>
</form>

<section class="tickets" aria-label="Daftar tiket">
@forelse($tickets as $ticket)
  <a class="ticket" href="{{ route('tickets.show', $ticket) }}">
    <div class="stub"><small>TIKET</small><b>#{{ $ticket->id }}</b></div>
    <div class="ticket-body">
      <h3>{{ $ticket->title }}</h3>
      <div class="meta"><span>{{ $ticket->category->name }}</span><span>dibuat {{ $ticket->created_at->format('d M Y') }}</span></div>
    </div>
    <div class="ticket-side">
      @include('tickets._status-badge')
      <span class="prio prio-{{ $ticket->priority }}">{{ $ticket->priority }}</span>
    </div>
  </a>
@empty
  <p class="empty">Belum ada tiket yang sesuai.</p>
@endforelse
</section>

<div class="pager">
  <span>Halaman {{ $tickets->currentPage() }} dari {{ $tickets->lastPage() }}</span>
  <div>
    @if($tickets->previousPageUrl())
    <a class="btn" href="{{ $tickets->previousPageUrl() }}">&larr; Sebelumnya</a>
    @endif
    @if($tickets->nextPageUrl())
    <a class="btn" href="{{ $tickets->nextPageUrl() }}">Berikutnya &rarr;</a>
    @endif
  </div>
</div>
@endsection
