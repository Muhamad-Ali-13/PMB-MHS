@extends('layouts.app')

@section('title','Data Fakultas')

@section('content')

<div class="flex justify-between mb-6">
    <h3 class="text-lg font-semibold">Daftar Fakultas</h3>

    <a href="{{ route('fakultas.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm">
        + Tambah Fakultas
    </a>
</div>

<div class="overflow-x-auto">
    <table class="w-full border border-slate-200 rounded-lg overflow-hidden">
        <thead class="bg-slate-100 text-slate-600 text-sm">
            <tr>
                <th class="p-3 text-left">Kode Fakultas</th>
                <th class="p-3 text-left">Nama Fakultas</th>
                <th class="p-3 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="text-sm">
            @forelse($data as $item)
            <tr class="border-t hover:bg-slate-50">
                <td class="p-3">{{ $item->kode_fakultas }}</td>
                <td class="p-3">{{ $item->nama_fakultas }}</td>
                <td class="p-3 text-center space-x-2">

                    <a href="{{ route('fakultas.edit',$item->kode_fakultas) }}"
                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-xs">
                        Edit
                    </a>

                    <form action="{{ route('fakultas.destroy',$item->kode_fakultas) }}"
                          method="POST"
                          class="inline delete-form">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs">
                            Hapus
                        </button>
                    </form>

                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="p-4 text-center text-slate-400">
                    Data belum tersedia
                </td>
            </tr>
            @endforelse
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
            cancelButtonColor: '#64748b',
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
