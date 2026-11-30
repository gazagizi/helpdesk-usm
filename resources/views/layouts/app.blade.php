<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Helpdesk TI Kampus</title>
  <style>
    /* Pengayaan tampilan: warna diambil dari logo USM, tanpa library/Vite. */
    :root{
      --cokelat:#3B2A1A; --cokelat-2:#6B4E2E; --emas:#B8894A;
      --kuning:#F5D90A; --kuning-muda:#FFF7C2;
      --merah:#C8102E; --hijau:#2E7D32;
      --kertas:#FFFFFF; --latar:#F3F1EC; --garis:#E4DED3;
      --mono:Consolas,"Cascadia Mono","Courier New",monospace;
      --sans:"Segoe UI",system-ui,-apple-system,Roboto,Arial,sans-serif;
    }
    *{box-sizing:border-box}
    body{margin:0;font:15px/1.55 var(--sans);color:var(--cokelat);background:var(--latar)}
    a{color:var(--cokelat)}
    :focus-visible{outline:3px solid var(--kuning);outline-offset:2px}
    h1{margin:0;font-size:30px;letter-spacing:-.3px;line-height:1.2}
    h2{font-size:19px;margin:28px 0 12px}

    /* Navigasi */
    .topbar{background:var(--cokelat);color:#fff;border-bottom:4px solid var(--kuning)}
    .topbar-inner{max-width:1040px;margin:0 auto;padding:0 20px;display:flex;align-items:center;gap:24px;min-height:60px;flex-wrap:wrap}
    .brand{display:flex;align-items:center;gap:10px;font-weight:700;color:#fff;text-decoration:none}
    .brand-mark{width:26px;height:30px;background:var(--kuning);border:2px solid var(--emas);border-radius:50% 50% 45% 45% / 30% 30% 70% 70%}
    .menu{display:flex;gap:4px;flex:1}
    .menu a{color:#EADFCB;text-decoration:none;padding:8px 12px;border-radius:6px;white-space:nowrap}
    .menu a:hover{background:rgba(255,255,255,.08);color:#fff}
    .menu a[aria-current="page"]{color:var(--cokelat);background:var(--kuning);font-weight:600}
    .user{display:flex;align-items:center;gap:10px;font-size:14px;color:#EADFCB}
    .user form{margin:0}
    .btn-ghost{background:transparent;color:#fff;border:1px solid rgba(255,255,255,.35);border-radius:6px;padding:6px 12px;font:inherit;cursor:pointer}
    .btn-ghost:hover{border-color:var(--kuning);color:var(--kuning)}

    main{max-width:1040px;margin:0 auto;padding:28px 20px 60px}

    /* Pesan */
    .flash{background:#EAF4EA;border-left:5px solid var(--hijau);padding:10px 14px;border-radius:6px;margin:0 0 20px;color:#1E4D21}
    .alert{list-style:none;background:#FBEAEC;border-left:5px solid var(--merah);padding:10px 14px;border-radius:6px;margin:0 0 20px;color:#7A0A1C}
    .error{color:var(--merah)}
    p.error{margin:4px 0 0;font-size:14px}

    /* Kartu dan judul halaman */
    .card{background:var(--kertas);border:1px solid var(--garis);border-radius:10px;padding:20px}
    .page-head{display:flex;align-items:flex-end;justify-content:space-between;gap:16px;margin-bottom:18px;flex-wrap:wrap}
    .page-head p{margin:4px 0 0;color:var(--cokelat-2)}
    .muted{color:var(--cokelat-2)}
    .section-title{margin:0;font-size:15px}
    .section-note{margin:2px 0 10px;font-size:13px;color:var(--cokelat-2)}

    /* Tombol */
    button,.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;border:2px solid var(--cokelat);border-radius:8px;
      padding:8px 16px;font:600 15px var(--sans);cursor:pointer;text-decoration:none;background:#fff;color:var(--cokelat)}
    button:disabled{opacity:.45;cursor:not-allowed}
    .btn-primary,button[type="submit"]{background:var(--kuning);box-shadow:3px 3px 0 var(--cokelat)}
    .btn-primary:hover,button[type="submit"]:hover:not(:disabled){transform:translate(-1px,-1px);box-shadow:4px 4px 0 var(--cokelat)}
    button.btn-danger,.btn-danger{background:#fff;color:var(--merah);border-color:var(--merah);box-shadow:none}
    button.btn-danger:hover:not(:disabled),.btn-danger:hover{background:var(--merah);color:#fff;transform:none;box-shadow:none}
    .actions{display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin-top:20px}
    .actions form{margin:0}

    /* Form */
    label{display:flex;flex-direction:column;gap:4px;margin-top:14px;font-size:14px;font-weight:600;color:var(--cokelat-2)}
    input,select,textarea{font:15px var(--sans);color:var(--cokelat);border:1px solid #CFC6B6;border-radius:7px;padding:8px 10px;background:#fff;width:100%;font-weight:400}
    textarea{min-height:110px;resize:vertical}
    input:focus,select:focus,textarea:focus{border-color:var(--emas);outline:3px solid var(--kuning-muda)}
    .form-card{max-width:640px}
    .form-card button[type="submit"]{margin-top:20px}
    .hint{margin:8px 0 0;padding-left:18px;font-size:13px;color:var(--cokelat-2)}
    .counter{font:12px var(--mono);color:var(--cokelat-2);align-self:flex-end}

    /* Ringkasan status */
    .summary{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:18px}
    .stat{background:var(--kertas);border:1px solid var(--garis);border-radius:10px;padding:12px 16px;display:flex;align-items:baseline;gap:10px}
    .stat b{font:700 28px var(--mono)}
    .stat-open{border-top:4px solid #2F5DA8}
    .stat-in_progress{border-top:4px solid #C98A00}
    .stat-resolved{border-top:4px solid var(--hijau)}

    /* Filter */
    .filters{display:grid;grid-template-columns:1.6fr 1fr auto;gap:12px;align-items:end;margin-bottom:18px}
    .filters label{margin-top:0}

    /* Daftar tiket: tiap baris berbentuk karcis */
    .tickets{display:flex;flex-direction:column;gap:10px}
    .ticket{display:grid;grid-template-columns:96px 1fr auto;background:var(--kertas);border:1px solid var(--garis);border-radius:10px;
      overflow:hidden;text-decoration:none;color:inherit;transition:transform .12s ease, box-shadow .12s ease}
    a.ticket:hover{transform:translateY(-1px);box-shadow:0 6px 14px rgba(59,42,26,.08)}
    .stub{position:relative;background:var(--kuning);display:flex;flex-direction:column;align-items:center;justify-content:center;
      border-right:2px dashed var(--cokelat);font-family:var(--mono);padding:10px 4px}
    .stub::before,.stub::after{content:"";position:absolute;right:-9px;width:16px;height:16px;border-radius:50%;background:var(--latar);border:1px solid var(--garis)}
    .stub::before{top:-9px} .stub::after{bottom:-9px}
    .stub small{font-size:11px;letter-spacing:1px;color:var(--cokelat-2)}
    .stub b{font-size:22px}
    .ticket-body{padding:12px 18px;min-width:0}
    .ticket-body h3{margin:0 0 4px;font-size:16px;overflow-wrap:anywhere}
    .meta{display:flex;gap:14px;flex-wrap:wrap;font-size:13px;color:var(--cokelat-2)}
    .ticket-side{display:flex;flex-direction:column;align-items:flex-end;justify-content:center;gap:6px;padding:12px 18px}
    .empty{background:var(--kertas);border:1px dashed #CFC6B6;border-radius:10px;padding:24px;text-align:center;color:var(--cokelat-2)}
    .pager{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-top:18px;color:var(--cokelat-2);flex-wrap:wrap}
    .pager div{display:flex;gap:8px}

    /* Badge status dan prioritas */
    .badge{display:inline-block;padding:2px 10px;border-radius:12px;font-size:13px;font-weight:600;white-space:nowrap}
    .badge-open{background:#DCE7FA;color:#1F3F75}
    .badge-in_progress{background:#FCEBC2;color:#6B4600}
    .badge-resolved{background:#DDF0DE;color:#1E4D21}
    .prio{font:600 12px var(--mono);letter-spacing:.5px;text-transform:uppercase;white-space:nowrap}
    .prio::before{content:"";display:inline-block;width:8px;height:8px;border-radius:50%;margin-right:6px;vertical-align:1px}
    .prio-high{color:var(--merah)} .prio-high::before{background:var(--merah)}
    .prio-medium{color:#A86A00} .prio-medium::before{background:#E0A100}
    .prio-low{color:#6F6A60} .prio-low::before{background:#B5AE9F}

    /* Detail tiket */
    .back-link{margin:0 0 10px;font-size:14px}
    .detail-head{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap}
    .stub-inline{background:var(--kuning);border:2px dashed var(--cokelat);border-radius:6px;padding:4px 10px;font:700 14px var(--mono);white-space:nowrap}
    .detail{display:grid;grid-template-columns:repeat(3,auto);justify-content:start;gap:8px 32px;margin:16px 0}
    .detail dt{font-size:12px;letter-spacing:1px;text-transform:uppercase;color:var(--cokelat-2)}
    .detail dd{margin:0;font-weight:600}
    .description{white-space:pre-wrap;border-top:1px solid var(--garis);padding-top:16px;margin:0}

    /* Login */
    .login{max-width:400px;margin:40px auto}
    .login h1{font-size:26px;margin-bottom:4px}
    .login p{margin:0 0 6px}
    .login-btn{width:100%;margin-top:20px}

    /* Panel MVP dan Vue */
    .toolbar{display:flex;gap:12px;align-items:end;flex-wrap:wrap}
    .toolbar label{margin-top:0;min-width:180px}
    .panel-list{list-style:none;padding:0;margin:14px 0 0;display:flex;flex-direction:column;gap:8px}
    .panel-list li{background:var(--kertas);border:1px solid var(--garis);border-left:5px solid var(--kuning);border-radius:8px;padding:10px 14px}
    .status-line{margin:12px 0 0;color:var(--cokelat-2)}
    .vue-form{margin-top:28px}
    .vue-form h2{margin-top:0}
    .vue-errors{list-style:none;padding:0;margin:10px 0 0}
    .vue-errors:empty{display:none}

    @media (max-width:720px){
      .menu{order:3;flex-basis:100%;overflow-x:auto}
      .summary,.filters{grid-template-columns:1fr}
      .ticket{grid-template-columns:72px 1fr}
      .stub{grid-row:span 2}
      .ticket-side{grid-column:2;flex-direction:row;justify-content:flex-start;padding:0 18px 12px}
      .detail{grid-template-columns:1fr}
      h1{font-size:26px}
    }
    @media (prefers-reduced-motion:reduce){ a.ticket,button{transition:none} a.ticket:hover,button:hover{transform:none} }
  </style>
</head>
<body>
<header class="topbar">
  <div class="topbar-inner">
    <a class="brand" href="{{ route('tickets.index') }}"><span class="brand-mark" aria-hidden="true"></span>Helpdesk TI Kampus</a>
    @auth
    <nav class="menu" aria-label="Menu utama">
      <a href="{{ route('tickets.index') }}" @if(request()->routeIs('tickets.*')) aria-current="page" @endif>Daftar tiket</a>
      <a href="{{ route('mvp.index') }}" @if(request()->routeIs('mvp.index')) aria-current="page" @endif>Panel MVP</a>
      <a href="{{ route('mvvm.index') }}" @if(request()->routeIs('mvvm.index')) aria-current="page" @endif>Panel Vue</a>
      <a href="{{ route('pelapor.profil') }}" @if(request()->routeIs('pelapor.profil')) aria-current="page" @endif>Profil</a>
    </nav>
    <div class="user">
      <span>Masuk sebagai {{ auth()->user()->name }}</span>
      <form method="post" action="{{ route('logout') }}">
        @csrf <button class="btn-ghost">Keluar</button>
      </form>
    </div>
    @endauth
  </div>
</header>
<main>
@if(session('success'))<p class="flash" role="status">{{ session('success') }}</p>@endif
@if($errors->any())
  <ul class="alert error" role="alert">
    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
  </ul>
@endif
@yield('content')
</main>
</body>
</html>
