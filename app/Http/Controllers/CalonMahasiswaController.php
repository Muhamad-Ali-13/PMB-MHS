<?php

namespace App\Http\Controllers;

use App\Models\CalonMahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CalonMahasiswaController extends Controller
{
    public function index()
    {
        $data = CalonMahasiswa::with('user')->latest()->get();
        return view('calon_mahasiswa.index', compact('data'));
    }

    public function create()
    {
        return view('calon_mahasiswa.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik' => 'required|digits:16|unique:calon_mahasiswa,nik',
            'nama_lengkap' => 'required|max:100',
            'alamat' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'agama' => 'required|max:50',
            'tempat_lahir' => 'required|max:100',
            'tanggal_lahir' => 'required|date',
            'no_hp' => 'required|max:15',
            'lulusan_tahun' => 'required|integer|min:2000|max:' . date('Y')
        ]);

        $kode = 'PMB-' . strtoupper(Str::random(6));

        CalonMahasiswa::create([
            'kode_pendaftaran' => $kode,
            'user_id' => Auth::id(),
            ...$validated
        ]);

        return redirect()->route('calon_mahasiswa.index')
            ->with('success', 'Pendaftaran berhasil ditambahkan');
    }

    public function show($kode)
    {
        $data = CalonMahasiswa::with('user')->findOrFail($kode);
        return view('calon_mahasiswa.show', compact('data'));
    }

    public function edit($kode)
    {
        $data = CalonMahasiswa::findOrFail($kode);
        return view('calon_mahasiswa.edit', compact('data'));
    }

    public function update(Request $request, $kode)
    {
        $data = CalonMahasiswa::findOrFail($kode);

        $validated = $request->validate([
            'nik' => 'required|digits:16|unique:calon_mahasiswa,nik,' . $kode . ',kode_pendaftaran',
            'nama_lengkap' => 'required|max:100',
            'alamat' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'agama' => 'required|max:50',
            'tempat_lahir' => 'required|max:100',
            'tanggal_lahir' => 'required|date',
            'no_hp' => 'required|max:15',
            'lulusan_tahun' => 'required|integer|min:2000|max:' . date('Y')
        ]);

        $data->update($validated);

        return redirect()->route('calon_mahasiswa.index')
            ->with('success', 'Data berhasil diperbarui');
    }

    public function destroy($kode)
    {
        CalonMahasiswa::destroy($kode);

        return redirect()->route('calon_mahasiswa.index')
            ->with('success', 'Data berhasil dihapus');
    }


}
