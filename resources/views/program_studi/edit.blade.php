@extends('layouts.app')

@section('title','Edit Program Studi')

@section('content')

<div class="max-w-xl mx-auto bg-white p-8 rounded-xl shadow border">

    <h2 class="text-lg font-semibold mb-6">Edit Program Studi</h2>

    <form method="POST"
          action="{{ route('program-studi.update',$data->kode_prodi) }}">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-sm mb-1">Kode Program Studi</label>
            <input type="text"
                value="{{ $data->kode_prodi }}"
                class="border rounded-lg px-3 py-2 w-full bg-gray-100"
                readonly>
        </div>

        <div class="mb-4">
            <label class="block text-sm mb-1">Nama Program Studi</label>
            <input type="text" name="nama_prodi"
                value="{{ old('nama_prodi',$data->nama_prodi) }}"
                class="border rounded-lg px-3 py-2 w-full">
            @error('nama_prodi')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm mb-1">Fakultas</label>
            <select name="kode_fakultas"
                class="border rounded-lg px-3 py-2 w-full">
                @foreach($fakultas as $f)
                    <option value="{{ $f->kode_fakultas }}"
                        {{ $data->kode_fakultas == $f->kode_fakultas ? 'selected' : '' }}>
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
                value="{{ old('biaya_pendaftaran',$data->biaya_pendaftaran) }}"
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
            <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded text-sm">
                Update
            </button>
        </div>

    </form>

</div>

@endsection
