<?php

namespace App\Http\Controllers;

use App\Models\JurnalKelas;
use Illuminate\Http\Request;

class JurnalKelasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $jurnals = JurnalKelas::latest('tanggal')->paginate(10);
    return view('jurnal-kelas.index', compact('jurnals'));
}

public function create()
{
    return view('jurnal-kelas.create');
}

public function store(Request $request)
{
    $validated = $request->validate([
        'tanggal' => 'required|date',
        'jam_ke' => 'required|string|max:20',
        'mata_pelajaran' => 'required|string|max:100',
        'nama_guru' => 'required|string|max:100',
        'kelas' => 'required|string|max:50',
        'materi' => 'required|string',
        'jumlah_siswa_hadir' => 'nullable|integer',
        'siswa_tidak_hadir' => 'nullable|string',
        'catatan' => 'nullable|string',
    ]);

    JurnalKelas::create($validated);

    return redirect()->route('jurnal-kelas.index')
        ->with('success', 'Jurnal berhasil ditambahkan.');
}

public function show(JurnalKelas $jurnalKelas)
{
    return view('jurnal-kelas.show', compact('jurnalKelas'));
}

public function edit(JurnalKelas $jurnalKelas)
{
    return view('jurnal-kelas.edit', compact('jurnalKelas'));
}

public function update(Request $request, JurnalKelas $jurnalKelas)
{
    $validated = $request->validate([
        'tanggal' => 'required|date',
        'jam_ke' => 'required|string|max:20',
        'mata_pelajaran' => 'required|string|max:100',
        'nama_guru' => 'required|string|max:100',
        'kelas' => 'required|string|max:50',
        'materi' => 'required|string',
        'jumlah_siswa_hadir' => 'nullable|integer',
        'siswa_tidak_hadir' => 'nullable|string',
        'catatan' => 'nullable|string',
    ]);

    $jurnalKelas->update($validated);

    return redirect()->route('jurnal-kelas.index')
        ->with('success', 'Jurnal berhasil diperbarui.');
}

public function destroy(JurnalKelas $jurnalKelas)
    {
        $jurnalKelas->delete();

        return redirect()->route('jurnal-kelas.index')
            ->with('success', 'Jurnal berhasil dihapus.');
    }
}

