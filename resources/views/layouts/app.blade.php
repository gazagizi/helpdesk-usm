<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Helpdesk TI Kampus</title>
  <style>
    body{font:16px sans-serif;max-width:960px;margin:32px auto;padding:0 16px}
    label{display:block;margin-top:12px} input,textarea,select{max-width:100%}
    table{width:100%;border-collapse:collapse} td,th{border:1px solid #ddd;padding:8px}
    .error{color:#a00} nav{margin-bottom:20px} button{margin:4px}
    .badge{display:inline-block;padding:2px 10px;border-radius:12px;font-size:14px;font-weight:600}
    .badge-open{background:#dbeafe;color:#1e3a8a}
    .badge-in_progress{background:#fef3c7;color:#78350f}
    .badge-resolved{background:#dcfce7;color:#14532d}
  </style>
</head>
<body>
<nav><a href="{{ route('tickets.index') }}">Daftar tiket</a>
@auth
<a href="{{ route('mvp.index') }}">Panel MVP</a>
<a href="{{ route('mvvm.index') }}">Panel Vue</a>
<span>Masuk sebagai {{ auth()->user()->name }}</span>
<form method="post" action="{{ route('logout') }}" style="display:inline">
  @csrf <button>Keluar</button>
</form>
@endauth
</nav>
@if(session('success'))<p role="status">{{ session('success') }}</p>@endif
@if($errors->any())
  <ul class="error" role="alert">
    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
  </ul>
@endif
@yield('content')
</body>
</html>
