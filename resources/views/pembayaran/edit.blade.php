@extends('layouts.app')

@section('title','Edit Pembayaran')

@section('content')

<div class="max-w-3xl mx-auto bg-white p-8 rounded-xl shadow border">

    <h2 class="text-xl font-semibold mb-6">Edit Pembayaran</h2>

    <form method="POST"
          action="{{ route('pembayaran.update',$data->kode_pembayaran) }}"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-sm mb-1">Nama Lengkap</label>
            <input type="text" name="nama_lengkap"
                value="{{ $data->nama_lengkap }}"
                class="border rounded-lg px-3 py-2 w-full">
        </div>

        <div class="mb-4">
            <label class="block text-sm mb-1">Ganti Bukti (opsional)</label>
            <input type="file" name="bukti_pembayaran"
                class="border rounded-lg px-3 py-2 w-full">
        </div>

        <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
            Update
        </button>

    </form>

</div>

@endsection
