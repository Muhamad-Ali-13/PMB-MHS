@extends('layouts.app')

@section('title', 'Tambah Calon Mahasiswa')

@section('content')

    <form action="{{ route('calon_mahasiswa.store') }}" method="POST" class="space-y-5">
        @csrf

        <div>
            <label>NIK</label>
            <input type="text" name="nik" value="{{ old('nik') }}" class="w-full border rounded p-2">
            @error('nik')
                <p class="text-red-500 text-xs">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Nama Lengkap</label>
            <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" class="w-full border rounded p-2">
            @error('nama_lengkap')
                <p class="text-red-500 text-xs">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Alamat</label>
            <textarea name="alamat" class="w-full border rounded p-2">{{ old('alamat') }}</textarea>
            @error('alamat')
                <p class="text-red-500 text-xs">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">

            <div>
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" class="w-full border rounded p-2">
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>

            <div>
                <label>Agama</label>
                <input type="text" name="agama" value="{{ old('agama') }}" class="w-full border rounded p-2">
            </div>

        </div>

        <div class="grid grid-cols-2 gap-4">

            <div>
                <label>Tempat Lahir</label>
                <input type="text" name="tempat_lahir" class="w-full border rounded p-2">
            </div>

            <div>
                <label>Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" class="w-full border rounded p-2">
            </div>

        </div>

        <div class="grid grid-cols-2 gap-4">

            <div>
                <label>No HP</label>
                <input type="text" name="no_hp" class="w-full border rounded p-2">
            </div>

            <div>
                <label>Tahun Lulusan</label>
                <input type="number" name="lulusan_tahun" class="w-full border rounded p-2">
            </div>

        </div>

        <button class="bg-blue-600 text-white px-6 py-2 rounded-lg">
            Simpan
        </button>

    </form>

@endsection
