<?php
namespace App\Http\Controllers;

use App\Models\Fakultas;
use Illuminate\Http\Request;

class FakultasController extends Controller
{
    public function index()
    {
        $data = Fakultas::all();
        return view('fakultas.index', compact('data'));
    }

    public function create()
    {
        return view('fakultas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_fakultas' => 'required|unique:fakultas',
            'nama_fakultas' => 'required'
        ]);

        Fakultas::create($request->all());

        return redirect()->route('fakultas.index')
            ->with('success', 'Fakultas berhasil ditambahkan');
    }

    public function edit($kode)
    {
        $fakultas = Fakultas::findOrFail($kode);
        return view('fakultas.edit', compact('fakultas'));
    }

    public function update(Request $request, $kode)
    {
        $fakultas = Fakultas::findOrFail($kode);

        $fakultas->update($request->all());

        return redirect()->route('fakultas.index')
            ->with('success', 'Fakultas berhasil diupdate');
    }

    public function destroy($kode)
    {
        Fakultas::destroy($kode);

        return redirect()->route('fakultas.index')
            ->with('success', 'Fakultas berhasil dihapus');
    }
}
