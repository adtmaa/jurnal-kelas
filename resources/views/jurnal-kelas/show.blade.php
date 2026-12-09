@extends('layouts.app')
@section('content')

<h2>Detail Jurnal Kelas</h2>

<table>
    <tr>
        <th>Tanggal</th>
        <td>{{ $jurnalKelas->tanggal }}</td>
    </tr>
    <tr>
        <th>Jam Ke</th>
        <td>{{ $jurnalKelas->jam_ke }}</td>
    </tr>
    <tr>
        <th>Mata Pelajaran</th>
        <td>{{ $jurnalKelas->mata_pelajaran }}</td>
    </tr>
    <tr>
        <th>Nama Guru</th>
        <td>{{ $jurnalKelas->nama_guru }}</td>
    </tr>
    <tr>
        <th>Kelas</th>
        <td>{{ $jurnalKelas->kelas }}</td>
    </tr>
    <tr>
        <th>Materi</th>
        <td>{{ $jurnalKelas->materi }}</td>
    </tr>
    <tr>
        <th>Jumlah Siswa Hadir</th>
        <td>{{ $jurnalKelas->jumlah_siswa_hadir ?? '-' }}</td>
    </tr>
    <tr>
        <th>Siswa Tidak Hadir</th>
        <td>{{ $jurnalKelas->siswa_tidak_hadir ?? '-' }}</td>
    </tr>
    <tr>
        <th>Catatan</th>
        <td>{{ $jurnalKelas->catatan ?? '-' }}</td>
    </tr>
</table>

<br>
<a href="{{ route('jurnal-kelas.index') }}" class="btn">← Kembali ke Daftar</a>

@endsection