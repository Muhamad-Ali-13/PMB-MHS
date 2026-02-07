@extends('layouts.app')

@section('title','Edit Fakultas')

@section('content')

<form action="{{ route('fakultas.update',$fakultas->kode_fakultas) }}" 
      method="POST" 
      class="space-y-6">
    @csrf
    @method('PUT')

    <div>
        <label class="block text-sm font-medium">Kode Fakultas</label>
        <input type="text"
               value="{{ $fakultas->kode_fakultas }}"
               disabled
               class="w-full border rounded-lg p-2 mt-1 bg-gray-100">
    </div>

    <div>
        <label class="block text-sm font-medium">Nama Fakultas</label>
        <input type="text" name="nama_fakultas"
               value="{{ old('nama_fakultas',$fakultas->nama_fakultas) }}"
               class="w-full border rounded-lg p-2 mt-1">
        @error('nama_fakultas')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex gap-3">
        <button class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg text-sm">
            Update
        </button>

        <a href="{{ route('fakultas.index') }}"
           class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded-lg text-sm">
            Kembali
        </a>
    </div>
</form>

@endsection
