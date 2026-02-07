@extends('layouts.app')
@section('title','Dashboard Mahasiswa')

@section('content')

<div class="max-w-5xl mx-auto">

    <h2 class="text-2xl font-semibold text-slate-700 mb-8">
        Dashboard Pendaftaran
    </h2>

    <div class="grid md:grid-cols-2 gap-6">

        <!-- Biodata -->
        <div class="bg-white rounded-xl shadow-md p-6 border">
            <h3 class="text-lg font-semibold mb-4">Status Biodata</h3>

            @if($calon)
                <span class="bg-green-100 text-green-700 px-3 py-1 rounded text-xs">
                    Sudah Mengisi
                </span>

                <div class="mt-4 text-sm text-gray-500">
                    {{ $calon->nama_lengkap }}
                </div>

                <a href="{{ route('mahasiswa.biodata.show') }}"
                   class="inline-block mt-4 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm">
                    Lihat Detail
                </a>
            @else
                <span class="bg-red-100 text-red-700 px-3 py-1 rounded text-xs">
                    Belum Mengisi
                </span>

                <a href="{{ route('mahasiswa.biodata.create') }}"
                   class="inline-block mt-4 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm">
                    Isi Biodata
                </a>
            @endif
        </div>

        <!-- Pembayaran -->
        <div class="bg-white rounded-xl shadow-md p-6 border">
            <h3 class="text-lg font-semibold mb-4">Status Pembayaran</h3>

            @if($pembayaran)

                @if($pembayaran->status == 'verified')
                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded text-xs">
                        Disetujui
                    </span>

                @elseif($pembayaran->status == 'rejected')
                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded text-xs">
                        Ditolak
                    </span>

                @else
                    <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded text-xs">
                        Pending
                    </span>
                @endif

                <a href="{{ route('mahasiswa.pembayaran.show') }}"
                   class="inline-block mt-4 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm">
                    Lihat Pembayaran
                </a>

            @else
                <span class="bg-red-100 text-red-700 px-3 py-1 rounded text-xs">
                    Belum Upload
                </span>

                <a href="{{ route('mahasiswa.pembayaran.create') }}"
                   class="inline-block mt-4 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm">
                    Upload Sekarang
                </a>
            @endif
        </div>

    </div>
</div>

@endsection
