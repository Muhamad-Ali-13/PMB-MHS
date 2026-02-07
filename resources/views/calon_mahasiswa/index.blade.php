@extends('layouts.app')

@section('title','Data Calon Mahasiswa')

@section('content')

<div class="flex justify-between mb-6">
    <h3 class="text-lg font-semibold">Daftar Calon Mahasiswa</h3>

    <a href="{{ route('calon_mahasiswa.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm">
        + Tambah Pendaftaran
    </a>
</div>

<div class="overflow-x-auto">
    <table class="w-full border border-slate-200 rounded-lg">
        <thead class="bg-slate-100 text-sm text-slate-600">
            <tr>
                <th class="p-3 text-left">Kode</th>
                <th class="p-3 text-left">Nama</th>
                <th class="p-3 text-left">NIK</th>
                <th class="p-3 text-left">No HP</th>
                <th class="p-3 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="text-sm">
            @foreach($data as $item)
            <tr class="border-t hover:bg-slate-50">
                <td class="p-3">{{ $item->kode_pendaftaran }}</td>
                <td class="p-3">{{ $item->nama_lengkap }}</td>
                <td class="p-3">{{ $item->nik }}</td>
                <td class="p-3">{{ $item->no_hp }}</td>
                <td class="p-3 text-center space-x-2">

                    <a href="{{ route('calon_mahasiswa.show',$item->kode_pendaftaran) }}"
                       class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-xs">
                        Detail
                    </a>

                    <a href="{{ route('calon_mahasiswa.edit',$item->kode_pendaftaran) }}"
                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-xs">
                        Edit
                    </a>

                    <form action="{{ route('calon_mahasiswa.destroy',$item->kode_pendaftaran) }}"
                          method="POST"
                          class="inline delete-form">
                        @csrf
                        @method('DELETE')
                        <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs">
                            Hapus
                        </button>
                    </form>

                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
document.querySelectorAll('.delete-form').forEach(form => {
    form.addEventListener('submit', function(e){
        e.preventDefault();
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            confirmButtonText: 'Ya, hapus'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>

@endsection
