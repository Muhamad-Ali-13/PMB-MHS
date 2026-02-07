@extends('layouts.app')

@section('title','Program Studi')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-xl font-semibold text-slate-700">Data Program Studi</h1>

    <a href="{{ route('program-studi.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm">
        + Tambah Program Studi
    </a>
</div>

{{-- Flash Message --}}
@if(session('success'))
    <div class="bg-green-100 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded-xl shadow border overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-slate-100 text-slate-600">
            <tr>
                <th class="px-4 py-3 text-left">Kode</th>
                <th class="px-4 py-3 text-left">Nama Prodi</th>
                <th class="px-4 py-3 text-left">Fakultas</th>
                <th class="px-4 py-3 text-left">Biaya Pendaftaran</th>
                <th class="px-4 py-3 text-center">Aksi</th>
            </tr>
        </thead>

        <tbody class="divide-y">
            @forelse($data as $row)
            <tr class="hover:bg-slate-50">
                <td class="px-4 py-3">{{ $row->kode_prodi }}</td>
                <td class="px-4 py-3">{{ $row->nama_prodi }}</td>
                <td class="px-4 py-3">{{ $row->fakultas->nama_fakultas }}</td>
                <td class="px-4 py-3">
                    Rp {{ number_format($row->biaya_pendaftaran,0,',','.') }}
                </td>
                <td class="px-4 py-3 text-center space-x-2">
                    <a href="{{ route('program-studi.edit',$row->kode_prodi) }}"
                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-xs">
                        Edit
                    </a>

                    <form action="{{ route('program-studi.destroy',$row->kode_prodi) }}"
                          method="POST" class="inline"
                          onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center py-4 text-gray-400">
                    Data Program Studi belum tersedia
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
