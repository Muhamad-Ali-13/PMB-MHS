@extends('layouts.app')

@section('title', 'Detail Pembayaran')

@section('breadcrumbs')
    <li>
        <div class="flex items-center">
            <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                    clip-rule="evenodd" />
            </svg>
            <a href="{{ route('pembayaran.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-blue-900">
                Pembayaran
            </a>
        </div>
    </li>
    <li>
        <div class="flex items-center">
            <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                    clip-rule="evenodd" />
            </svg>
            <span class="ml-1 text-sm font-medium text-gray-700">Detail</span>
        </div>
    </li>
@endsection

@section('content')
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-900 to-blue-800 px-6 py-4">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-xl font-bold text-white">Detail Pembayaran</h1>
                    <p class="text-blue-200 text-sm mt-1">Kode: {{ $pembayaran->kode_pembayaran }}</p>
                </div>
                <div>
                    @if ($pembayaran->status == 'verified')
                        <span
                            class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Verified
                        </span>
                    @elseif($pembayaran->status == 'rejected')
                        <span
                            class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Rejected
                        </span>
                    @else
                        <span
                            class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Pending
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="p-6">
            <!-- Informasi Pembayaran -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <!-- Informasi Calon Mahasiswa -->
                <div class="bg-gray-50 rounded-lg p-6 border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-200">
                        <svg class="w-5 h-5 inline mr-2 text-blue-900" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Informasi Calon Mahasiswa
                    </h3>
                    <div class="space-y-3">
                        <div>
                            <p class="text-sm text-gray-500">Nama Lengkap</p>
                            <p class="font-medium text-gray-900">{{ $pembayaran->nama_lengkap }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Kode Pendaftaran</p>
                            <p class="font-medium text-gray-900">{{ $pembayaran->kode_pendaftaran }}</p>
                        </div>
                        @if ($pembayaran->calonMahasiswa)
                            <div>
                                <p class="text-sm text-gray-500">NIK</p>
                                <p class="font-medium text-gray-900">{{ $pembayaran->calonMahasiswa->nik }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">No. HP</p>
                                <p class="font-medium text-gray-900">{{ $pembayaran->calonMahasiswa->no_hp }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Informasi Program Studi -->
                <div class="bg-gray-50 rounded-lg p-6 border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-200">
                        <svg class="w-5 h-5 inline mr-2 text-blue-900" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        Informasi Program Studi
                    </h3>
                    <div class="space-y-3">
                        <div>
                            <p class="text-sm text-gray-500">Program Studi</p>
                            <p class="font-medium text-gray-900">
                                {{ $pembayaran->programStudi->nama_prodi ?? '-' }}
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Kode Prodi</p>
                            <p class="font-medium text-gray-900">{{ $pembayaran->kode_prodi }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Fakultas</p>
                            <p class="font-medium text-gray-900">
                                {{ $pembayaran->fakultas->nama_fakultas ?? '-' }}
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Kode Fakultas</p>
                            <p class="font-medium text-gray-900">{{ $pembayaran->kode_fakultas }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bukti Pembayaran -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    <svg class="w-5 h-5 inline mr-2 text-blue-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Bukti Pembayaran
                </h3>
                @if ($pembayaran->bukti_pembayaran)
                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                        <img src="{{ Storage::url($pembayaran->bukti_pembayaran) }}" alt="Bukti Pembayaran"
                            class="max-w-md mx-auto rounded-lg shadow-sm">
                        <div class="mt-4 text-center">
                            <a href="{{ Storage::url($pembayaran->bukti_pembayaran) }}" target="_blank"
                                class="inline-flex items-center text-blue-900 hover:text-blue-800 font-medium">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                                Download Bukti Pembayaran
                            </a>
                        </div>
                    </div>
                @else
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-yellow-800">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.698-.833-2.464 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                            </svg>
                            Bukti pembayaran belum diupload
                        </div>
                    </div>
                @endif
            </div>

            <!-- Status Verifikasi -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Informasi Status -->
                <div class="bg-gray-50 rounded-lg p-6 border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-200">
                        <svg class="w-5 h-5 inline mr-2 text-blue-900" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Status Verifikasi
                    </h3>
                    <div class="space-y-4">
                        <div>
                            <p class="text-sm text-gray-500">Status</p>
                            <p class="font-medium text-gray-900">
                                @if ($pembayaran->status == 'verified')
                                    <span class="text-green-600">Terverifikasi</span>
                                @elseif($pembayaran->status == 'rejected')
                                    <span class="text-red-600">Ditolak</span>
                                @else
                                    <span class="text-yellow-600">Menunggu Verifikasi</span>
                                @endif
                            </p>
                        </div>

                        @if ($pembayaran->validated_by && $pembayaran->validator)
                            <div>
                                <p class="text-sm text-gray-500">Divertifikasi Oleh</p>
                                <p class="font-medium text-gray-900">
                                    {{ $pembayaran->validator->name }}
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Tanggal Verifikasi</p>
                                <p class="font-medium text-gray-900">
                                    {{ \Carbon\Carbon::parse($pembayaran->validated_at)->format('d/m/Y H:i') }}
                                </p>
                            </div>
                        @endif

                        @if ($pembayaran->rejection_reason)
                            <div>
                                <p class="text-sm text-gray-500">Alasan Penolakan</p>
                                <p class="font-medium text-gray-900 text-red-600">
                                    {{ $pembayaran->rejection_reason }}
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Informasi Waktu -->
                <div class="bg-gray-50 rounded-lg p-6 border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-200">
                        <svg class="w-5 h-5 inline mr-2 text-blue-900" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Informasi Waktu
                    </h3>
                    <div class="space-y-4">
                        <div>
                            <p class="text-sm text-gray-500">Tanggal Dibuat</p>
                            <p class="font-medium text-gray-900">
                                {{ \Carbon\Carbon::parse($pembayaran->created_at)->format('d/m/Y H:i') }}
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Terakhir Diperbarui</p>
                            <p class="font-medium text-gray-900">
                                {{ \Carbon\Carbon::parse($pembayaran->updated_at)->format('d/m/Y H:i') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Actions -->
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-between items-center">
            <div>
                <a href="{{ route('mahasiswa.dashboard') }}"
                    class="inline-flex items-center text-gray-600 hover:text-gray-900 font-medium">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Daftar
                </a>
            </div>

            <div class="flex items-center space-x-3">
                @if (auth()->user()->role == 'admin' && $pembayaran->status == 'pending')
                    <!-- Modal Trigger untuk Reject -->
                    <button onclick="openRejectModal()"
                        class="px-4 py-2 text-sm font-medium text-white bg-red-600 hover:bg-red-700 rounded-lg transition-colors flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        Tolak
                    </button>

                    <!-- Approve Button -->
                    <form action="{{ route('pembayaran.verify', $pembayaran->kode_pembayaran) }}" method="POST">
                        @csrf
                        @method('POST')
                        <input type="hidden" name="status" value="verified">
                        <button type="submit" onclick="return confirm('Setujui pembayaran ini?')"
                            class="px-4 py-2 text-sm font-medium text-white bg-green-600 hover:bg-green-700 rounded-lg transition-colors flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            Setujui
                        </button>
                    </form>
                @endif

                @if (auth()->user()->role == 'admin' && $pembayaran->status != 'verified')
                    <a href="{{ route('pembayaran.edit', $pembayaran->kode_pembayaran) }}"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Edit
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal untuk Reject -->
    <div id="rejectModal"
        class="fixed inset-0 bg-gray-500 bg-opacity-75 hidden flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-xl shadow-xl max-w-md w-full">
            <form action="{{ route('pembayaran.verify', $pembayaran->kode_pembayaran) }}" method="POST">
                @csrf
                @method('POST')
                <input type="hidden" name="status" value="rejected">

                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Tolak Pembayaran</h3>
                </div>

                <div class="px-6 py-4">
                    <div class="mb-4">
                        <label for="rejection_reason" class="block text-sm font-medium text-gray-700 mb-2">
                            Alasan Penolakan
                        </label>
                        <textarea id="rejection_reason" name="rejection_reason" rows="3"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-900/20 focus:border-blue-900 outline-none"
                            required></textarea>
                    </div>
                </div>

                <div class="px-6 py-4 border-t border-gray-200 flex justify-end space-x-3">
                    <button type="button" onclick="closeRejectModal()"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-4 py-2 text-sm font-medium text-white bg-red-600 hover:bg-red-700 rounded-lg transition-colors">
                        Tolak Pembayaran
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openRejectModal() {
            document.getElementById('rejectModal').classList.remove('hidden');
        }

        function closeRejectModal() {
            document.getElementById('rejectModal').classList.add('hidden');
            document.getElementById('rejection_reason').value = '';
        }
    </script>
@endsection
