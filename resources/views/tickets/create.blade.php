@extends('layouts.app')
@section('content')
<h1>Buat tiket</h1>
<form method="post" action="{{ route('tickets.store') }}">
  @include('tickets._form')
</form>
@endsection
