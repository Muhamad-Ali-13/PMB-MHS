@extends('layouts.app')

@section('title','Tambah Program Studi')

@section('content')

<div class="max-w-xl mx-auto bg-white p-8 rounded-xl shadow border">

    <h2 class="text-lg font-semibold mb-6">Tambah Program Studi</h2>

    <form method="POST" action="{{ route('program-studi.store') }}">
        @csrf

        <div class="mb-4">
            <label class="block text-sm mb-1">Kode Program Studi</label>
            <input type="text" name="kode_prodi"
                value="{{ old('kode_prodi') }}"
                class="border rounded-lg px-3 py-2 w-full">
            @error('kode_prodi')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm mb-1">Nama Program Studi</label>
            <input type="text" name="nama_prodi"
                value="{{ old('nama_prodi') }}"
                class="border rounded-lg px-3 py-2 w-full">
            @error('nama_prodi')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm mb-1">Fakultas</label>
            <select name="kode_fakultas"
                class="border rounded-lg px-3 py-2 w-full">
                <option value="">-- Pilih Fakultas --</option>
                @foreach($fakultas as $f)
                    <option value="{{ $f->kode_fakultas }}"
                        {{ old('kode_fakultas') == $f->kode_fakultas ? 'selected' : '' }}>
                        {{ $f->nama_fakultas }}
                    </option>
                @endforeach
            </select>
            @error('kode_fakultas')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label class="block text-sm mb-1">Biaya Pendaftaran</label>
            <input type="number" name="biaya_pendaftaran"
                value="{{ old('biaya_pendaftaran') }}"
                class="border rounded-lg px-3 py-2 w-full">
            @error('biaya_pendaftaran')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end space-x-2">
            <a href="{{ route('program-studi.index') }}"
               class="px-4 py-2 rounded border text-sm">
                Kembali
            </a>
            <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm">
                Simpan
            </button>
        </div>

    </form>

</div>

@endsection
