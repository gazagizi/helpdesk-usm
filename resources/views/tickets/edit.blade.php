@extends('layouts.app')
@section('content')
<p class="back-link"><a href="{{ route('tickets.show', $ticket) }}">&larr; Kembali ke detail</a></p>
<div class="card form-card">
  <h1>Edit tiket</h1>
  <form method="post" action="{{ route('tickets.update', $ticket) }}">
    @method('PUT')
    @include('tickets._form')
  </form>
</div>
@endsection
