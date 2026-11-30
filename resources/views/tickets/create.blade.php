@extends('layouts.app')
@section('content')
<p class="back-link"><a href="{{ route('tickets.index') }}">&larr; Kembali ke daftar</a></p>
<div class="card form-card">
  <h1>Buat tiket</h1>
  <form method="post" action="{{ route('tickets.store') }}">
    @include('tickets._form')
  </form>
</div>
@endsection
