@extends('layouts.app')
@section('title','Detail Biodata')

@section('content')

<div class="max-w-3xl mx-auto bg-white p-8 rounded-xl shadow border">

    <h2 class="text-xl font-semibold mb-6">Detail Biodata</h2>

    <div class="space-y-3 text-sm">
        <p><strong>NIK:</strong> {{ $calon->nik }}</p>
        <p><strong>Nama:</strong> {{ $calon->nama_lengkap }}</p>
        <p><strong>TTL:</strong> {{ $calon->tempat_lahir }},
            {{ $calon->tanggal_lahir }}</p>
        <p><strong>No HP:</strong> {{ $calon->no_hp }}</p>
        <p><strong>Alamat:</strong> {{ $calon->alamat }}</p>
    </div>

    <a href="{{ route('mahasiswa.biodata.edit') }}"
       class="inline-block mt-6 bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">
        Edit
    </a>

</div>

@endsection
