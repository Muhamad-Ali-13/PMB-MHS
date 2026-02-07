<?php

namespace App\Http\Controllers;

use App\Models\CalonMahasiswa;
use App\Models\Pembayaran;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role == 'admin') {
            return $this->adminDashboard();
        } else {
            return $this->mahasiswaDashboard($user);
        }
    }

    private function adminDashboard()
    {
        // Data statistik
        $totalMahasiswa = CalonMahasiswa::count();
        $totalPembayaran = Pembayaran::count();

        // Pembayaran berdasarkan status
        $pendingPembayaran = Pembayaran::where('status', 'pending')->count();
        $approvedPembayaran = Pembayaran::where('status', 'verified')->count();
        $rejectedPembayaran = Pembayaran::where('status', 'rejected')->count();

        // Mahasiswa yang sudah bayar
        $sudahBayar = CalonMahasiswa::whereHas('pembayaran', function ($query) {
            $query->where('status', 'verified');
        })->get(['kode_pendaftaran', 'nama_lengkap']);

        // Mahasiswa yang belum bayar
        $belumBayar = CalonMahasiswa::whereDoesntHave('pembayaran', function ($query) {
            $query->where('status', 'verified');
        })->get(['kode_pendaftaran', 'nama_lengkap']);

        // Chart data
        $chartData = [
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            'pendaftar' => $this->getMonthlyRegistrations(),
            'pembayaran' => $this->getMonthlyPayments()
        ];

        return view('dashboard.index', compact(
            'totalMahasiswa',
            'totalPembayaran',
            'pendingPembayaran',
            'approvedPembayaran',
            'rejectedPembayaran',
            'sudahBayar',
            'belumBayar',
            'chartData'
        ));
    }

    private function mahasiswaDashboard($user)
    {
        // Ambil data calon mahasiswa user
        $calonMahasiswa = CalonMahasiswa::where('user_id', $user->id)->first();

        if (!$calonMahasiswa) {
            return view('dashboard.mahasiswa-empty', compact('user'));
        }

        // Ambil data pembayaran
        $pembayaran = $calonMahasiswa->pembayaran;

        // Status pendaftaran
        $statusPendaftaran = $pembayaran ? $pembayaran->status : 'belum_bayar';

        return view('dashboard.mahasiswa', compact(
            'user',
            'calonMahasiswa',
            'pembayaran',
            'statusPendaftaran'
        ));
    }

    private function getMonthlyRegistrations()
    {
        $currentYear = date('Y');
        $data = [];

        for ($i = 1; $i <= 12; $i++) {
            $count = CalonMahasiswa::whereYear('created_at', $currentYear)
                ->whereMonth('created_at', $i)
                ->count();
            $data[] = $count;
        }

        return $data;
    }

    private function getMonthlyPayments()
    {
        $currentYear = date('Y');
        $data = [];

        for ($i = 1; $i <= 12; $i++) {
            $count = Pembayaran::whereYear('created_at', $currentYear)
                ->whereMonth('created_at', $i)
                ->where('status', 'verified')
                ->count();
            $data[] = $count;
        }

        return $data;
    }
}
