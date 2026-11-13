@extends('pasien.layout')
@section('title', 'Edit Pasien')
@section('content')
<div class="panel"><h2>Edit Data Pasien</h2>
<form method="POST" action="{{ route('pasien.update', $pasien->id) }}">
   @csrf
   @method('PUT')
   </form>
<div class="field">
    <label for="rm">Nomor Rekam Medis</label>
    <input id="rm" name="rm" maxlength="20" required value="{{ old('rm', $pasien->rm ?? '') }}" placeholder="RM-0004">
</div>
<div class="field">
    <label for="nama">Nama Lengkap</label>
    <input id="nama" name="nama" maxlength="100" required value="{{ old('nama', $pasien->nama ?? '') }}">
</div>
<div class="field">
    <label for="tgl_lahir">Tanggal Lahir</label>
    <input id="tgl_lahir" type="date" name="tgl_lahir" value="{{ old('tgl_lahir', isset($pasien) && $pasien->tgl_lahir ? $pasien->tgl_lahir->format('Y-m-d') : '') }}">
</div>
<div class="field">
    <label for="domisili">Domisili / Alamat</label>
    <input id="domisili" name="domisili" maxlength="255" required value="{{ old('domisili', $pasien->domisili ?? '') }}">
</div>
<div class="field">
    <label for="kontak_nama">Nama Kontak Darurat</label>
    <input id="kontak_nama" name="kontak_nama" maxlength="100" required value="{{ old('kontak_nama', $pasien->kontak_nama ?? '') }}">
</div>
<div class="field">
    <label for="kontak_telp">Telepon Kontak Darurat</label>
    <input id="kontak_telp" name="kontak_telp" maxlength="20" required value="{{ old('kontak_telp', $pasien->kontak_telp ?? '') }}">
</div>
    <button class="btn">Simpan Perubahan</button>
    <a class="btn muted" href="{{ route('pasien.index') }}">Batal</a>
</form></div>
@endsection
