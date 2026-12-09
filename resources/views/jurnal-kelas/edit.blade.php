@extends('layouts.app')
@section('content')

<h2>Edit Jurnal Kelas</h2>

<form action="{{ route('jurnal-kelas.update', $jurnalKelas) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Tanggal</label>
    <input type="date" name="tanggal" value="{{ old('tanggal', $jurnalKelas->tanggal) }}">
    @error('tanggal') <small>{{ $message }}</small> @enderror

    <label>Jam Ke</label>
    <input type="text" name="jam_ke" value="{{ old('jam_ke', $jurnalKelas->jam_ke) }}">
    @error('jam_ke') <small>{{ $message }}</small> @enderror

    <label>Mata Pelajaran</label>
    <input type="text" name="mata_pelajaran" value="{{ old('mata_pelajaran', $jurnalKelas->mata_pelajaran) }}">
    @error('mata_pelajaran') <small>{{ $message }}</small> @enderror

    <label>Nama Guru</label>
    <input type="text" name="nama_guru" value="{{ old('nama_guru', $jurnalKelas->nama_guru) }}">
    @error('nama_guru') <small>{{ $message }}</small> @enderror

    <label>Kelas</label>
    <input type="text" name="kelas" value="{{ old('kelas', $jurnalKelas->kelas) }}">
    @error('kelas') <small>{{ $message }}</small> @enderror

    <label>Materi</label>
    <textarea name="materi" rows="3">{{ old('materi', $jurnalKelas->materi) }}</textarea>
    @error('materi') <small>{{ $message }}</small> @enderror

    <label>Jumlah Siswa Hadir</label>
    <input type="number" name="jumlah_siswa_hadir" value="{{ old('jumlah_siswa_hadir', $jurnalKelas->jumlah_siswa_hadir) }}">

    <label>Siswa Tidak Hadir</label>
    <textarea name="siswa_tidak_hadir" rows="2">{{ old('siswa_tidak_hadir', $jurnalKelas->siswa_tidak_hadir) }}</textarea>

    <label>Catatan</label>
    <textarea name="catatan" rows="2">{{ old('catatan', $jurnalKelas->catatan) }}</textarea>

    <br><br>
    <button type="submit" class="btn">Update</button>
    <a href="{{ route('jurnal-kelas.index') }}">Batal</a>
</form>

@endsection