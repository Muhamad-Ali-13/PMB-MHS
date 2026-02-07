@extends('layouts.app')

@section('title', 'Detail Calon Mahasiswa')

@section('content')

    <div class="max-w-4xl mx-auto">

        <!-- Header Card -->
        <div class="bg-blue-600 text-white rounded-t-2xl p-6 shadow-md">
            <h2 class="text-xl font-semibold">
                {{ $data->nama_lengkap }}
            </h2>
            <p class="text-sm opacity-90">
                Kode Pendaftaran: {{ $data->kode_pendaftaran }}
            </p>
        </div>

        <!-- Body Card -->
        <div class="bg-white rounded-b-2xl shadow-md border border-slate-200 p-8">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">

                <div>
                    <p class="text-slate-500">NIK</p>
                    <p class="font-medium text-slate-700">{{ $data->nik }}</p>
                </div>

                <div>
                    <p class="text-slate-500">Jenis Kelamin</p>
                    <p class="font-medium text-slate-700">
                        {{ $data->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                    </p>
                </div>

                <div>
                    <p class="text-slate-500">Agama</p>
                    <p class="font-medium text-slate-700">{{ $data->agama }}</p>
                </div>

                <div>
                    <p class="text-slate-500">No HP</p>
                    <p class="font-medium text-slate-700">{{ $data->no_hp }}</p>
                </div>

                <div>
                    <p class="text-slate-500">Tempat, Tanggal Lahir</p>
                    <p class="font-medium text-slate-700">
                        {{ $data->tempat_lahir }},
                        {{ \Carbon\Carbon::parse($data->tanggal_lahir)->format('d M Y') }}
                    </p>
                </div>

                <div>
                    <p class="text-slate-500">Tahun Lulusan</p>
                    <p class="font-medium text-slate-700">{{ $data->lulusan_tahun }}</p>
                </div>

                <div class="md:col-span-2">
                    <p class="text-slate-500">Alamat</p>
                    <p class="font-medium text-slate-700">
                        {{ $data->alamat }}
                    </p>
                </div>

                <div>
                    <p class="text-slate-500">User Account</p>
                    <p class="font-medium text-slate-700">
                        {{ $data->user->email ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-slate-500">Tanggal Daftar</p>
                    <p class="font-medium text-slate-700">
                        {{ $data->created_at->format('d M Y H:i') }}
                    </p>
                </div>

            </div>

            <!-- Buttons -->
            <div class="flex gap-4 mt-8">

                <a href="{{ route('calon_mahasiswa.edit', $data->kode_pendaftaran) }}"
                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-2 rounded-lg text-sm shadow-sm">
                    Edit
                </a>

                <a href="{{ route('calon_mahasiswa.index') }}"
                    class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded-lg text-sm shadow-sm">
                    Kembali
                </a>

            </div>

        </div>

    </div>

@endsection
