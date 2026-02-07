@extends('layouts.app')

@section('title', 'Laporan Pembayaran')

@section('content')

    <div class="mb-6 flex justify-between items-center">
        <h3 class="text-lg font-semibold text-slate-700">
            Laporan Pembayaran PMB
        </h3>

        <a href="{{ route('laporan.export') }}"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm shadow">
            Export PDF
        </a>
    </div>

    <!-- Filter -->
    <form method="GET" class="bg-slate-50 p-4 rounded-lg mb-6 border">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <select name="status" class="border rounded-lg px-3 py-2 text-sm">
                <option value="">-- Semua Status --</option>
                <option value="pending">Pending</option>
                <option value="approved">Approved</option>
                <option value="rejected">Rejected</option>
            </select>

            <input type="date" name="from" class="border rounded-lg px-3 py-2 text-sm">

            <input type="date" name="to" class="border rounded-lg px-3 py-2 text-sm">

        </div>

        <div class="mt-4">
            <button class="bg-slate-800 hover:bg-slate-900 text-white px-4 py-2 rounded text-sm">
                Filter
            </button>
        </div>
    </form>

    <!-- Table -->
    <div class="overflow-x-auto bg-white rounded-xl shadow border">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-100 text-slate-600">
                <tr>
                    <th class="px-4 py-3 text-left">Nama</th>
                    <th class="px-4 py-3 text-left">Prodi</th>
                    <th class="px-4 py-3 text-left">Fakultas</th>
                    <th class="px-4 py-3 text-left">Nominal</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-left">Validator</th>
                    <th class="px-4 py-3 text-left">Tanggal</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @forelse($data as $row)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3">{{ $row->nama_lengkap }}</td>
                        <td class="px-4 py-3">{{ $row->programStudi->nama_prodi }}</td>
                        <td class="px-4 py-3">{{ $row->fakultas->nama_fakultas }}</td>
                        <td class="px-4 py-3 font-medium text-slate-700">
                            Rp {{ number_format($row->jumlah_pembayaran, 0, ',', '.') }}
                        </td>

                        <td class="px-4 py-3">
                            @if ($row->status == 'verified')
                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">Approved</span>
                            @elseif($row->status == 'rejected')
                                <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs">Rejected</span>
                            @else
                                <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs">Pending</span>
                            @endif
                        </td>

                        <td class="px-4 py-3">
                            {{ $row->validator->email ?? '-' }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $row->created_at->format('d M Y') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-gray-400">
                            Data tidak ditemukan
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection
