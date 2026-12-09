@extends('layouts.app')
@section('content')

<h2>Daftar Jurnal Kelas</h2>

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

<a href="{{ route('jurnal-kelas.create') }}" class="btn">+ Tambah Jurnal</a>

<table>
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Jam Ke</th>
            <th>Mapel</th>
            <th>Guru</th>
            <th>Kelas</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    @forelse($jurnals as $jurnal)
        <tr>
            <td>{{ $jurnal->tanggal }}</td>
            <td>{{ $jurnal->jam_ke }}</td>
            <td>{{ $jurnal->mata_pelajaran }}</td>
            <td>{{ $jurnal->nama_guru }}</td>
            <td>{{ $jurnal->kelas }}</td>
            <td>
                <a href="{{ route('jurnal-kelas.show', $jurnal) }}">Detail</a> |
                <a href="{{ route('jurnal-kelas.edit', $jurnal) }}">Edit</a> |
                <form action="{{ route('jurnal-kelas.destroy', $jurnal) }}" method="POST" style="display:inline"
                      onsubmit="return confirm('Yakin hapus jurnal ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background:none;border:none;color:red;cursor:pointer;">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="6">Belum ada data jurnal.</td>
        </tr>
    @endforelse
    </tbody>
</table>

<div style="margin-top:15px;">
    {{ $jurnals->links() }}
</div>

@endsection