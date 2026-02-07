<?php

namespace App\Http\Controllers;

use App\Models\ProgramStudi;
use App\Models\Fakultas;
use Illuminate\Http\Request;

class ProgramStudiController extends Controller
{
    public function index()
    {
        $data = ProgramStudi::with('fakultas')->get();
        return view('program_studi.index', compact('data'));
    }

    public function create()
    {
        $fakultas = Fakultas::all();
        return view('program_studi.create', compact('fakultas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_prodi' => 'required|max:10|unique:program_studi,kode_prodi',
            'nama_prodi' => 'required|max:100',
            'kode_fakultas' => 'required|exists:fakultas,kode_fakultas',
            'biaya_pendaftaran' => 'required|numeric|min:0'
        ]);

        ProgramStudi::create($validated);

        return redirect()->route('program-studi.index')
            ->with('success', 'Program Studi berhasil ditambahkan');
    }

    public function edit($kode_prodi)
    {
        $data = ProgramStudi::findOrFail($kode_prodi);
        $fakultas = Fakultas::all();

        return view('program_studi.edit', compact('data', 'fakultas'));
    }

    public function update(Request $request, $kode_prodi)
    {
        $prodi = ProgramStudi::findOrFail($kode_prodi);

        $validated = $request->validate([
            'nama_prodi' => 'required|max:100',
            'kode_fakultas' => 'required|exists:fakultas,kode_fakultas',
            'biaya_pendaftaran' => 'required|numeric|min:0'
        ]);

        $prodi->update($validated);

        return redirect()->route('program-studi.index')
            ->with('success', 'Program Studi berhasil diperbarui');
    }

    public function destroy($kode_prodi)
    {
        ProgramStudi::destroy($kode_prodi);

        return redirect()->route('program-studi.index')
            ->with('success', 'Program Studi berhasil dihapus');
    }
}
