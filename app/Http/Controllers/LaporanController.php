<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pembayaran::with([
            'calonMahasiswa',
            'programStudi',
            'fakultas',
            'validator'
        ]);

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->from && $request->to) {
            $query->whereBetween('created_at', [$request->from, $request->to]);
        }

        $data = $query->get();

        $total = $data->sum('jumlah_pembayaran');

        return view('laporan.index', compact('data', 'total'));
    }


    public function export(Request $request)
    {
        $data = Pembayaran::with([
            'calonMahasiswa',
            'programStudi',
            'fakultas',
            'validator'
        ])->get();

        $total = $data->sum('jumlah_pembayaran');

        $pdf = Pdf::loadView('laporan.pdf', compact('data', 'total'))
            ->setPaper('A4', 'landscape');

        return $pdf->download('laporan_pembayaran_pmb.pdf');
    }
}
