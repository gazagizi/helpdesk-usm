@extends('layouts.app')
@section('content')
<h1>Masuk Helpdesk</h1>
<form method="post" action="{{ route('login.store') }}">
  @csrf
  <label>Email <input type="email" name="email" value="{{ old('email') }}" required></label>
  <label>Password <input type="password" name="password" required autocomplete="current-password"></label>
  <button>Masuk</button>
</form>
@endsection
