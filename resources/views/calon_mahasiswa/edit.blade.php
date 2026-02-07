@extends('layouts.app')

@section('title', 'Edit Calon Mahasiswa')

@section('content')

    <form action="{{ route('calon-mahasiswa.update', $data->kode_pendaftaran) }}" method="POST" class="space-y-6">

        @csrf
        @method('PUT')

        <!-- Kode Pendaftaran -->
        <div>
            <label class="block text-sm font-medium text-slate-700">
                Kode Pendaftaran
            </label>
            <input type="text" value="{{ $data->kode_pendaftaran }}" disabled
                class="w-full mt-1 border rounded-lg p-2 bg-slate-100 text-slate-500">
        </div>

        <!-- NIK -->
        <div>
            <label class="block text-sm font-medium text-slate-700">
                NIK
            </label>
            <input type="text" name="nik" value="{{ old('nik', $data->nik) }}"
                class="w-full mt-1 border rounded-lg p-2 focus:ring-2 focus:ring-blue-500">
            @error('nik')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Nama Lengkap -->
        <div>
            <label class="block text-sm font-medium text-slate-700">
                Nama Lengkap
            </label>
            <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $data->nama_lengkap) }}"
                class="w-full mt-1 border rounded-lg p-2 focus:ring-2 focus:ring-blue-500">
            @error('nama_lengkap')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Alamat -->
        <div>
            <label class="block text-sm font-medium text-slate-700">
                Alamat
            </label>
            <textarea name="alamat" rows="3" class="w-full mt-1 border rounded-lg p-2 focus:ring-2 focus:ring-blue-500">{{ old('alamat', $data->alamat) }}</textarea>
            @error('alamat')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Grid 2 Kolom -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- Jenis Kelamin -->
            <div>
                <label class="block text-sm font-medium text-slate-700">
                    Jenis Kelamin
                </label>
                <select name="jenis_kelamin" class="w-full mt-1 border rounded-lg p-2 focus:ring-2 focus:ring-blue-500">
                    <option value="L" {{ old('jenis_kelamin', $data->jenis_kelamin) == 'L' ? 'selected' : '' }}>
                        Laki-laki
                    </option>
                    <option value="P" {{ old('jenis_kelamin', $data->jenis_kelamin) == 'P' ? 'selected' : '' }}>
                        Perempuan
                    </option>
                </select>
                @error('jenis_kelamin')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Agama -->
            <div>
                <label class="block text-sm font-medium text-slate-700">
                    Agama
                </label>
                <input type="text" name="agama" value="{{ old('agama', $data->agama) }}"
                    class="w-full mt-1 border rounded-lg p-2 focus:ring-2 focus:ring-blue-500">
                @error('agama')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tempat Lahir -->
            <div>
                <label class="block text-sm font-medium text-slate-700">
                    Tempat Lahir
                </label>
                <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $data->tempat_lahir) }}"
                    class="w-full mt-1 border rounded-lg p-2 focus:ring-2 focus:ring-blue-500">
                @error('tempat_lahir')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tanggal Lahir -->
            <div>
                <label class="block text-sm font-medium text-slate-700">
                    Tanggal Lahir
                </label>
                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $data->tanggal_lahir) }}"
                    class="w-full mt-1 border rounded-lg p-2 focus:ring-2 focus:ring-blue-500">
                @error('tanggal_lahir')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- No HP -->
            <div>
                <label class="block text-sm font-medium text-slate-700">
                    No HP
                </label>
                <input type="text" name="no_hp" value="{{ old('no_hp', $data->no_hp) }}"
                    class="w-full mt-1 border rounded-lg p-2 focus:ring-2 focus:ring-blue-500">
                @error('no_hp')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tahun Lulusan -->
            <div>
                <label class="block text-sm font-medium text-slate-700">
                    Tahun Lulusan
                </label>
                <input type="number" name="lulusan_tahun" value="{{ old('lulusan_tahun', $data->lulusan_tahun) }}"
                    class="w-full mt-1 border rounded-lg p-2 focus:ring-2 focus:ring-blue-500">
                @error('lulusan_tahun')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

        </div>

        <!-- Buttons -->
        <div class="flex gap-4 pt-4">
            <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg shadow-sm">
                Update
            </button>

            <a href="{{ route('calon-mahasiswa.index') }}"
                class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg shadow-sm">
                Kembali
            </a>
        </div>

    </form>

@endsection
