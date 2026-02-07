<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Chart.js -->
@if(request()->routeIs('dashboard'))
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endif
</head>

<body class="bg-slate-100 text-slate-800 antialiased">

    <div class="flex min-h-screen">

        <!-- Sidebar -->
        <aside class="w-64 bg-[#0B1C2D] text-slate-300 flex flex-col">

            <!-- Logo -->
            <div class="px-6 py-6 border-b border-slate-700">
                <h1 class="text-xl font-semibold text-white tracking-wide">
                    PMB Mandiri
                </h1>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-4 py-6 space-y-1 text-sm font-medium">

                @php
                    $menuClass = 'flex items-center px-4 py-2.5 rounded-lg transition-all duration-200';
                    $inactive = 'text-slate-300 hover:bg-slate-800 hover:text-white';
                    $active = 'bg-blue-600 text-white shadow-md';
                @endphp
                @if (auth()->check() && auth()->user()->role == 'admin')
                    <a href="{{ route('dashboard') }}"
                        class="{{ $menuClass }} {{ request()->routeIs('dashboard') ? $active : $inactive }}">
                        Dashboard
                    </a>

                    <a href="{{ route('fakultas.index') }}"
                        class="{{ $menuClass }} {{ request()->routeIs('fakultas.*') ? $active : $inactive }}">
                        Fakultas
                    </a>

                    <a href="{{ route('program-studi.index') }}"
                        class="{{ $menuClass }} {{ request()->routeIs('program-studi.*') ? $active : $inactive }}">
                        Program Studi
                    </a>

                    <a href="{{ route('calon_mahasiswa.index') }}"
                        class="{{ $menuClass }} {{ request()->routeIs('calon-mahasiswa.*') ? $active : $inactive }}">
                        Calon Mahasiswa
                    </a>

                    <a href="{{ route('pembayaran.index') }}"
                        class="{{ $menuClass }} {{ request()->routeIs('pembayaran.*') ? $active : $inactive }}">
                        Pembayaran
                    </a>
                    <a href="{{ route('laporan.index') }}"
                        class="{{ $menuClass }} {{ request()->routeIs('laporan.*') ? $active : $inactive }}">
                        Laporan
                    </a>
                @endif

                @if (auth()->check() && auth()->user()->role == 'mahasiswa')
                    <a href="{{ route('mahasiswa.dashboard') }}"
                        class="{{ $menuClass }} {{ request()->routeIs('mahasiswa.dashboard') ? $active : $inactive }}">
                        Dashboard
                    </a>
                    <a href="{{ route('mahasiswa.biodata.create') }}"
                        class="{{ $menuClass }} {{ request()->routeIs('calon-mahasiswa.*') ? $active : $inactive }}">
                        Biodata
                    </a>

                    <a href="{{ route('mahasiswa.pembayaran.create') }}"
                        class="{{ $menuClass }} {{ request()->routeIs('pembayaran.*') ? $active : $inactive }}">
                        Pembayaran
                    </a>
                @endif




            </nav>

            <!-- Logout -->
            <div class="px-4 pb-6">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        class="w-full bg-red-500 hover:bg-red-600 text-white py-2.5 rounded-lg text-sm transition shadow-sm">
                        Logout
                    </button>
                </form>
            </div>

        </aside>


        <!-- Main Content -->
        <div class="flex-1 flex flex-col">

            <!-- Topbar -->
            <header class="bg-white border-b border-slate-200 px-8 py-4 flex justify-between items-center shadow-sm">

                <div>
                    <h2 class="text-lg font-semibold text-slate-700">
                        @yield('title', 'Dashboard')
                    </h2>
                    <p class="text-xs text-slate-400">
                        Sistem Pendaftaran Mahasiswa Baru
                    </p>
                </div>

                <div class="text-sm text-slate-600">
                    {{ auth()->user()->email ?? '' }}
                </div>

            </header>

            <!-- Page Content -->
            <main class="flex-1 p-8">

                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
                    @yield('content')
                </div>

            </main>

        </div>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '{{ session('success') }}',
                confirmButtonColor: '#2563eb'
            })
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: '{{ session('error') }}',
                confirmButtonColor: '#dc2626'
            })
        </script>
    @endif

</body>

</html>
