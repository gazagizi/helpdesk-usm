@extends('layouts.app')
@section('content')
<h1>Daftar tiket</h1>
<p><a href="{{ route('tickets.create') }}">Buat tiket</a></p>
<form method="get" action="{{ route('tickets.index') }}">
  <label>Cari judul <input name="q" value="{{ $q }}" maxlength="120"></label>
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
<p>Kategori terpilih: {{ $selectedCategory?->name ?? 'Semua kategori' }}</p>
<h2>Ringkasan status</h2>
<p>Dihitung dari seluruh hasil pencarian dan filter, bukan hanya baris di halaman ini.</p>
<ul>
  @foreach(\App\Models\Ticket::STATUS_LABELS as $status => $label)
  <li><span class="badge badge-{{ $status }}">{{ $label }}</span> {{ $summary[$status] ?? 0 }} tiket</li>
  @endforeach
</ul>
<table>
<thead><tr><th>Judul</th><th>Kategori</th><th>Prioritas</th><th>Status</th></tr></thead>
<tbody>
@forelse($tickets as $ticket)
<tr>
  <td><a href="{{ route('tickets.show', $ticket) }}">{{ $ticket->title }}</a></td>
  <td>{{ $ticket->category->name }}</td>
  <td>{{ $ticket->priority }}</td><td>@include('tickets._status-badge')</td>
</tr>
@empty
<tr><td colspan="4">Belum ada tiket yang sesuai.</td></tr>
@endforelse
</tbody></table>
<p>Jumlah hasil: {{ $tickets->total() }}</p>
@if($tickets->previousPageUrl())
<a href="{{ $tickets->previousPageUrl() }}">Sebelumnya</a>
@endif
@if($tickets->nextPageUrl())
<a href="{{ $tickets->nextPageUrl() }}">Berikutnya</a>
@endif
@endsection
