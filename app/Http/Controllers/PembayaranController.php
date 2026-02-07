<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\CalonMahasiswa;
use App\Models\ProgramStudi;
use App\Models\Fakultas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PembayaranController extends Controller
{

    public function index()
    {
        // Admin melihat semua, mahasiswa hanya miliknya sendiri
        if (Auth::user()->role == 'admin') {
            $data = Pembayaran::with([
                'calonMahasiswa',
                'programStudi',
                'fakultas',
                'validator'
            ])->latest()->paginate(10);
        } else {
            $data = Pembayaran::whereHas('calonMahasiswa', function ($query) {
                $query->where('user_id', Auth::id());
            })->with(['programStudi', 'fakultas'])
                ->latest()
                ->paginate(10);
        }

        return view('pembayaran.index', compact('data'));
    }

    public function create()
    {
        // Hanya mahasiswa yang belum punya pembayaran
        if (Auth::user()->role == 'admin') {
            $calon = CalonMahasiswa::all();
        } else {
            $calonMahasiswa = CalonMahasiswa::where('user_id', Auth::id())->first();
            if (!$calonMahasiswa) {
                return redirect()->route('calon-mahasiswa.create')
                    ->with('error', 'Isi data diri terlebih dahulu');
            }
            $calon = collect([$calonMahasiswa]);
        }

        $prodi = ProgramStudi::all();
        $fakultas = Fakultas::all();

        return view('pembayaran.create', compact('calon', 'prodi', 'fakultas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_pendaftaran' => 'required|exists:calon_mahasiswa,kode_pendaftaran',
            'kode_prodi' => 'required|exists:program_studi,kode_prodi',
            'kode_fakultas' => 'required|exists:fakultas,kode_fakultas',
            'nama_lengkap' => 'required|max:100',
            'bukti_pembayaran' => 'required|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        // Cek apakah sudah ada pembayaran untuk calon mahasiswa ini
        $existing = Pembayaran::where('kode_pendaftaran', $validated['kode_pendaftaran'])->first();
        if ($existing) {
            return back()->with('error', 'Calon mahasiswa ini sudah melakukan pembayaran');
        }

        $kode = 'PAY-' . date('Ymd') . '-' . strtoupper(Str::random(3));

        $filePath = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');

        Pembayaran::create([
            'kode_pembayaran' => $kode,
            'kode_pendaftaran' => $validated['kode_pendaftaran'],
            'kode_prodi' => $validated['kode_prodi'],
            'kode_fakultas' => $validated['kode_fakultas'],
            'nama_lengkap' => $validated['nama_lengkap'],
            'bukti_pembayaran' => $filePath,
            'status' => 'pending',
            'created_at' => now()
        ]);

        if (Auth::user()->role == 'admin') {
            return redirect()->route('pembayaran.index')
                ->with('success', 'Pembayaran berhasil ditambahkan');
        }

        return redirect()->route('dashboard')
            ->with('success', 'Pembayaran berhasil dikirim. Kode: ' . $kode);
    }

    public function show(Pembayaran $pembayaran)
    {
        // Cek hak akses
        if (
            Auth::user()->role != 'admin' &&
            $pembayaran->calonMahasiswa->user_id != Auth::id()
        ) {
            abort(403);
        }

        // Load semua relasi yang dibutuhkan
        $pembayaran->load([
            'calonMahasiswa.user',
            'programStudi.fakultas',
            'fakultas',
            'validator'
        ]);

        return view('pembayaran.show', compact('pembayaran'));
    }

    public function edit(Pembayaran $pembayaran)
    {
        // Cek hak akses
        if (
            Auth::user()->role != 'admin' &&
            $pembayaran->calonMahasiswa->user_id != Auth::id()
        ) {
            abort(403);
        }

        if ($pembayaran->status == 'verified') {
            return back()->with('error', 'Pembayaran sudah diverifikasi dan tidak dapat diubah');
        }

        $calon = CalonMahasiswa::all();
        $prodi = ProgramStudi::all();
        $fakultas = Fakultas::all();

        return view('pembayaran.edit', compact('pembayaran', 'calon', 'prodi', 'fakultas'));
    }

    public function update(Request $request, Pembayaran $pembayaran)
    {
        // Cek hak akses
        if (
            Auth::user()->role != 'admin' &&
            $pembayaran->calonMahasiswa->user_id != Auth::id()
        ) {
            abort(403);
        }

        if ($pembayaran->status == 'verified') {
            return back()->with('error', 'Pembayaran sudah diverifikasi');
        }

        $validated = $request->validate([
            'kode_pendaftaran' => 'required|exists:calon_mahasiswa,kode_pendaftaran',
            'kode_prodi' => 'required|exists:program_studi,kode_prodi',
            'kode_fakultas' => 'required|exists:fakultas,kode_fakultas',
            'nama_lengkap' => 'required|max:100',
            'bukti_pembayaran' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('bukti_pembayaran')) {
            // Hapus file lama
            if ($pembayaran->bukti_pembayaran) {
                Storage::disk('public')->delete($pembayaran->bukti_pembayaran);
            }

            // Simpan file baru
            $validated['bukti_pembayaran'] = $request->file('bukti_pembayaran')
                ->store('bukti_pembayaran', 'public');
        }

        // Reset status ke pending jika ada perubahan bukti
        $validated['status'] = 'pending';
        $validated['validated_by'] = null;
        $validated['validated_at'] = null;
        $validated['rejection_reason'] = null;

        $pembayaran->update($validated);

        if (Auth::user()->role == 'admin') {
            return redirect()->route('pembayaran.index')
                ->with('success', 'Pembayaran berhasil diperbarui');
        }

        return redirect()->route('dashboard')
            ->with('success', 'Pembayaran berhasil diperbarui');
    }

    public function destroy(Pembayaran $pembayaran)
    {
        // Hanya admin yang bisa menghapus
        if (AUth::user()->role != 'admin') {
            abort(403);
        }

        if ($pembayaran->bukti_pembayaran) {
            Storage::disk('public')->delete($pembayaran->bukti_pembayaran);
        }

        $pembayaran->delete();

        return back()->with('success', 'Pembayaran berhasil dihapus');
    }

    public function verify(Request $request, Pembayaran $pembayaran)
    {
        // Hanya admin yang bisa verifikasi
        if (Auth::user()->role != 'admin') {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:verified,rejected',
            'rejection_reason' => 'required_if:status,rejected|max:255'
        ]);

        $updateData = [
            'status' => $request->status,
            'validated_by' => Auth::id(),
            'validated_at' => now()
        ];

        if ($request->status == 'rejected') {
            $updateData['rejection_reason'] = $request->rejection_reason;
        } else {
            $updateData['rejection_reason'] = null;
        }

        $pembayaran->update($updateData);

        return back()->with('success', 'Pembayaran berhasil ' . ($request->status == 'verified' ? 'diverifikasi' : 'ditolak'));
    }
}
