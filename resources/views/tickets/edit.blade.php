@extends('layouts.app')
@section('content')
<h1>Edit tiket</h1>
<form method="post" action="{{ route('tickets.update', $ticket) }}">
  @method('PUT')
  @include('tickets._form')
</form>
@endsection
