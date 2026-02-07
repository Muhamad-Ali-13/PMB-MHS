<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Models\CalonMahasiswa;
use App\Models\Fakultas;
use App\Models\Pembayaran;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;


class MahasiswaController extends Controller
{
    /* ================= DASHBOARD ================= */

    public function dashboard()
    {
        $userId = Auth::id();

        $calon = CalonMahasiswa::where('user_id', $userId)->first();

        $pembayaran = null;

        if ($calon) {
            $pembayaran = Pembayaran::where(
                'kode_pendaftaran',
                $calon->kode_pendaftaran
            )->first();
        }

        return view('mahasiswa.dashboard', compact('calon', 'pembayaran'));
    }


    /* ================= BIODATA ================= */

    public function biodataCreate()
    {
        $calon = CalonMahasiswa::where('user_id', Auth::id())->first();

        if ($calon) {
            return redirect()->route('mahasiswa.biodata.show');
        }

        return view('mahasiswa.biodata.create');
    }

    public function biodataStore(Request $request)
    {
        $request->validate([
            'nik' => 'required',
            'nama_lengkap' => 'required',
            'alamat' => 'required',
            'jenis_kelamin' => 'required',
            'agama' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'no_hp' => 'required',
            'lulusan_tahun' => 'required|numeric'
        ]);

        $kode = 'PMB-' . strtoupper(Str::random(6));

        CalonMahasiswa::create([
            'kode_pendaftaran' => $kode,
            'user_id' => Auth::id(),
            ...$request->except('_token')
        ]);

        return redirect()->route('mahasiswa.dashboard')
            ->with('success', 'Biodata berhasil disimpan');
    }

    public function biodataShow()
    {
        $calon = CalonMahasiswa::where('user_id', Auth::id())->firstOrFail();

        return view('mahasiswa.biodata.show', compact('calon'));
    }

    public function biodataEdit()
    {
        $calon = CalonMahasiswa::where('user_id', Auth::id())->firstOrFail();

        return view('mahasiswa.biodata.edit', compact('calon'));
    }

    public function biodataUpdate(Request $request)
    {
        $calon = CalonMahasiswa::where('user_id', Auth::id())->firstOrFail();

        $calon->update($request->all());

        return redirect()->route('mahasiswa.biodata.show')
            ->with('success', 'Biodata berhasil diperbarui');
    }


    /* ================= PEMBAYARAN ================= */

    public function pembayaranCreate()
    {
        $prodi = ProgramStudi::all();
        $fakultas = Fakultas::all();

        return view('mahasiswa.pembayaran.create', compact('prodi', 'fakultas'));
    }

    public function pembayaranStore(Request $request)
    {
        $calon = CalonMahasiswa::where('user_id', Auth::id())->first();

        if (!$calon) {
            return back()->with('error', 'Isi biodata dulu.');
        }

        $validated = $request->validate([
            'kode_prodi' => 'required|exists:program_studi,kode_prodi',
            'kode_fakultas' => 'required|exists:fakultas,kode_fakultas',
            'nama_lengkap' => 'required|max:100',
            'bukti_pembayaran' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $kode = 'PAY-' . strtoupper(Str::random(6));

        $filePath = $request->file('bukti_pembayaran')
            ->store('bukti_pembayaran', 'public');

        $prodi = ProgramStudi::findOrFail($request->kode_prodi);
        Pembayaran::create([
            'kode_pembayaran'   => $kode,
            'kode_pendaftaran'  => $calon->kode_pendaftaran,
            'kode_prodi'        => $request->kode_prodi,
            'kode_fakultas'     => $request->kode_fakultas,
            'nama_lengkap'      => $request->nama_lengkap,
            'jumlah_pembayaran' => $prodi->biaya_pendaftaran,
            'bukti_pembayaran'  => $filePath,
            'status'            => 'pending'
        ]);

        return redirect()->route('mahasiswa.dashboard')
            ->with('success', 'Pembayaran berhasil diupload');
    }


    public function pembayaranShow()
    {
        $calon = CalonMahasiswa::where('user_id', Auth::id())->firstOrFail();

        $pembayaran = Pembayaran::where(
            'kode_pendaftaran',
            $calon->kode_pendaftaran
        )->firstOrFail();

        return view('mahasiswa.pembayaran.show', compact('pembayaran'));
    }
}
