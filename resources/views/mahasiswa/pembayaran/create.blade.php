@extends('layouts.app')
@section('title', 'Upload Pembayaran')

@section('content')

    <div class="max-w-3xl mx-auto bg-white p-8 rounded-xl shadow border">

        <h2 class="text-xl font-semibold mb-6">Upload Bukti Pembayaran</h2>

        <form method="POST" action="{{ route('mahasiswa.pembayaran.store') }}" enctype="multipart/form-data">
            @csrf

            <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" class="border rounded-lg px-3 py-2 w-full mb-4"
                required>

            <select name="kode_fakultas" class="border rounded-lg px-3 py-2 w-full mb-4" required>
                <option value="">Pilih Fakultas</option>
                @foreach (\App\Models\Fakultas::all() as $f)
                    <option value="{{ $f->kode_fakultas }}">
                        {{ $f->nama_fakultas }}
                    </option>
                @endforeach
            </select>

            <div class="mb-4">
                <label class="text-sm font-medium">Program Studi</label>
                <select name="kode_prodi" class="border rounded w-full p-2">
                    @foreach ($prodi as $prodi)
                        <option value="{{ $prodi->kode_prodi }}">
                            {{ $prodi->nama_prodi }}
                            (Rp {{ number_format($prodi->biaya_pendaftaran, 0, ',', '.') }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">
                    Jumlah Pembayaran
                </label>
                <input type="number" name="jumlah_pembayaran" class="border rounded-lg px-3 py-2 w-full"
                    placeholder="Masukkan nominal pembayaran" required>
            </div>

            <input type="file" name="bukti_pembayaran" class="border rounded-lg px-3 py-2 w-full mb-4" required>

            <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
                Upload
            </button>

        </form>

    </div>

@endsection
