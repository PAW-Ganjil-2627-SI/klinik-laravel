<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Klinik Rawat Jalan')</title>
    <style>
        body{font-family:Arial,sans-serif;background:#f4f7fb;color:#202938;margin:0}
        header{background:#155e75;color:white;padding:20px max(20px,calc((100% - 1050px)/2))}
        header h1{margin:0 0 12px;font-size:24px} nav a{color:white;margin-right:18px}
        main{max-width:1050px;margin:28px auto;padding:0 18px}
        .panel{background:white;border-radius:10px;padding:22px;box-shadow:0 3px 12px #0001}
        input{padding:10px;border:1px solid #cbd5e1;border-radius:5px;max-width:100%;box-sizing:border-box}
        label{display:block;margin:14px 0 6px} .btn{display:inline-block;padding:9px 13px;border:0;border-radius:5px;background:#0e7490;color:white;text-decoration:none;cursor:pointer}
        .danger{background:#b91c1c}.muted{background:#64748b}.success{background:#dcfce7;padding:10px;border-radius:5px}
        .error{color:#b91c1c;font-size:14px} table{width:100%;border-collapse:collapse;margin:18px 0}
        th,td{text-align:left;padding:10px;border-bottom:1px solid #e2e8f0;vertical-align:top} th{background:#ecfeff}
        .actions{display:flex;gap:6px;align-items:center;flex-wrap:wrap}.search{display:flex;gap:8px;flex-wrap:wrap}
        .field{margin-bottom:8px}.field input{width:100%;max-width:550px} footer{text-align:center;padding:25px;color:#64748b}
    </style>
</head>
<body>
<header>
    <h1>Klinik Rawat Jalan</h1>
    <nav><a href="{{ route('pasien.index') }}">Daftar Pasien</a><a href="{{ route('pasien.create') }}">Tambah Pasien</a></nav>
</header>
<main>
    @if(session('success')) <p class="success">{{ session('success') }}</p> @endif
    @if($errors->any())
        <div class="error"><strong>Periksa kembali input:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    @yield('content')
</main>
<footer>Modul Manajemen Pasien — Kelompok 2</footer>
</body>
</html>
