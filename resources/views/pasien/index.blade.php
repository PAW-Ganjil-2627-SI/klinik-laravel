@extends('pasien.layout')
@section('title', 'Daftar Pasien')
@section('content')
<div class="panel">
    <h2>Daftar Pasien</h2>
    <p>Modul manajemen profil pasien, nomor rekam medis, domisili, dan kontak darurat.</p>
    
    {{-- Tampilkan Info User yang Sedang Login & Role-nya --}}
    @auth
        <p style="font-size: 14px; color: #555; margin-bottom: 15px;">
            Halo, <strong>{{ auth()->user()->name }}</strong> (Role: <strong>{{ ucfirst(auth()->user()->role) }}</strong>)
        </p>
    @endauth

    <form class="search" method="GET" action="{{ route('pasien.index') }}">
        <input name="search" value="{{ $search ?? '' }}" placeholder="Cari nama atau nomor rekam medis">
        <button class="btn">Cari</button>
        <a class="btn muted" href="{{ route('pasien.index') }}">Reset</a>
        
        {{-- Tombol Tambah Pasien (Admin & Petugas) --}}
        @if(auth()->check() && (auth()->user()->role == 'admin' || auth()->user()->role == 'petugas'))
            <a class="btn" href="{{ route('pasien.create') }}">+ Tambah Pasien</a>
        @endif
    </form>
    <table>
        <thead><tr><th>No. RM</th><th>Nama</th><th>Tanggal Lahir</th><th>Domisili</th><th>Kontak Darurat</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse($pasien as $p)
            <tr>
                <td>{{ $p->rm }}</td><td>{{ $p->nama }}</td>
                <td>{{ $p->tgl_lahir ? $p->tgl_lahir->format('d-m-Y') : '-' }}</td>
                <td>{{ $p->domisili }}</td><td>{{ $p->kontak_nama }} — {{ $p->kontak_telp }}</td>
                <td><div class="actions">
                    {{-- Tombol Edit (Admin & Petugas) --}}
                    @if(auth()->check() && (auth()->user()->role == 'admin' || auth()->user()->role == 'petugas'))
                        <a class="btn" href="{{ route('pasien.edit', $p) }}">Edit</a>
                    @endif

                    {{-- Tombol Hapus (Hanya Admin) --}}
                    @if(auth()->check() && auth()->user()->role == 'admin')
                        <form method="POST" action="{{ route('pasien.destroy', $p) }}" onsubmit="return confirm('Yakin hapus data pasien ini?')">
                            @csrf @method('DELETE') <button class="btn danger">Hapus</button>
                        </form>
                    @endif
                </div></td>
            </tr>
        @empty
            <tr><td colspan="6">Belum ada data pasien.</td></tr>
        @endforelse
        </tbody>
    </table>
    {{ $pasien->links() }}
</div>
@endsection