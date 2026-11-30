@extends('layouts.app')
@section('content')
<div class="card login">
  <h1>Masuk Helpdesk</h1>
  <p class="muted">Laporkan dan pantau masalah TI kampus.</p>
  <form method="post" action="{{ route('login.store') }}">
    @csrf
    <label>Email <input type="email" name="email" value="{{ old('email') }}" required></label>
    <label>Password <input type="password" name="password" required autocomplete="current-password"></label>
    <button class="btn-primary login-btn">Masuk</button>
  </form>
</div>
@endsection
