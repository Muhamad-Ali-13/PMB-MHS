@extends('layouts.app')
@section('title','Isi Biodata')

@section('content')

<div class="max-w-3xl mx-auto bg-white p-8 rounded-xl shadow border">

    <h2 class="text-xl font-semibold mb-6">Form Biodata</h2>

    <form method="POST" action="{{ route('mahasiswa.biodata.store') }}">
        @csrf

        <div class="grid md:grid-cols-2 gap-4">

            <input type="text" name="nik" placeholder="NIK"
                class="border rounded-lg px-3 py-2" required>

            <input type="text" name="nama_lengkap" placeholder="Nama Lengkap"
                class="border rounded-lg px-3 py-2" required>

            <input type="text" name="tempat_lahir" placeholder="Tempat Lahir"
                class="border rounded-lg px-3 py-2" required>

            <input type="date" name="tanggal_lahir"
                class="border rounded-lg px-3 py-2" required>

            <select name="jenis_kelamin"
                class="border rounded-lg px-3 py-2" required>
                <option value="">Jenis Kelamin</option>
                <option value="L">Laki-laki</option>
                <option value="P">Perempuan</option>
            </select>

            <input type="text" name="agama" placeholder="Agama"
                class="border rounded-lg px-3 py-2" required>

            <input type="text" name="no_hp" placeholder="No HP"
                class="border rounded-lg px-3 py-2" required>

            <input type="number" name="lulusan_tahun" placeholder="Tahun Lulus"
                class="border rounded-lg px-3 py-2" required>

        </div>

        <textarea name="alamat" placeholder="Alamat"
            class="border rounded-lg px-3 py-2 w-full mt-4" required></textarea>

        <button class="mt-6 bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
            Simpan
        </button>

    </form>

</div>

@endsection
