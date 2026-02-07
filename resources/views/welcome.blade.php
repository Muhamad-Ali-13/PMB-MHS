<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Sistem Pendaftaran Mahasiswa Baru Mandiri">
        
        <title>PMB Mandiri - Pendaftaran Mahasiswa Baru</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            .scroll-smooth {
                scroll-behavior: smooth;
            }
        </style>
    </head>
    <body class="bg-gray-50 font-sans scroll-smooth">
        <!-- Navigation -->
        <nav class="bg-white shadow-sm sticky top-0 z-50">
            <div class="container mx-auto px-4 py-4">
                <div class="flex justify-between items-center">
                    <!-- Logo -->
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-lg bg-blue-900 flex items-center justify-center">
                            <span class="text-white font-bold text-xl">PMB</span>
                        </div>
                        <div>
                            <h1 class="text-xl font-bold text-blue-900">PMB Mandiri</h1>
                            <p class="text-sm text-gray-600">Pendaftaran Mahasiswa Baru</p>
                        </div>
                    </div>
                    
                    <!-- Navigation Links - Desktop -->
                    <div class="hidden md:flex items-center space-x-8">
                        <a href="#home" class="font-medium text-gray-700 hover:text-blue-900 transition-colors duration-300">Beranda</a>
                        <a href="#features" class="font-medium text-gray-700 hover:text-blue-900 transition-colors duration-300">Fitur</a>
                        <a href="#steps" class="font-medium text-gray-700 hover:text-blue-900 transition-colors duration-300">Cara Daftar</a>
                        <a href="#contact" class="font-medium text-gray-700 hover:text-blue-900 transition-colors duration-300">Kontak</a>
                    </div>
                    
                    <!-- Auth Buttons -->
                    <div class="flex items-center space-x-4">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="bg-blue-900 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-800 transition-colors duration-300">
                                Dashboard
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="border-2 border-blue-900 text-blue-900 px-4 py-2 rounded-lg font-semibold hover:bg-blue-900 hover:text-white transition-colors duration-300">
                                    Logout
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-900 font-medium transition-colors duration-300">
                                Masuk
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="bg-blue-900 text-white px-6 py-2 rounded-lg font-semibold hover:bg-blue-800 transition-colors duration-300">
                                    Daftar Sekarang
                                </a>
                            @endif
                        @endauth
                    </div>
                    
                    <!-- Mobile menu button -->
                    <button id="mobile-menu-button" class="md:hidden text-gray-700 focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
                
                <!-- Mobile menu -->
                <div id="mobile-menu" class="hidden md:hidden mt-4 pb-4">
                    <div class="flex flex-col space-y-4">
                        <a href="#home" class="font-medium text-gray-700 hover:text-blue-900 transition-colors duration-300">Beranda</a>
                        <a href="#features" class="font-medium text-gray-700 hover:text-blue-900 transition-colors duration-300">Fitur</a>
                        <a href="#steps" class="font-medium text-gray-700 hover:text-blue-900 transition-colors duration-300">Cara Daftar</a>
                        <a href="#contact" class="font-medium text-gray-700 hover:text-blue-900 transition-colors duration-300">Kontak</a>
                        <div class="pt-4 border-t border-gray-200">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="block bg-blue-900 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-800 transition-colors duration-300 text-center mb-2">
                                    Dashboard
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full border-2 border-blue-900 text-blue-900 px-4 py-2 rounded-lg font-semibold hover:bg-blue-900 hover:text-white transition-colors duration-300">
                                        Logout
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="block text-center text-gray-700 hover:text-blue-900 font-medium transition-colors duration-300 mb-2">
                                    Masuk
                                </a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="block bg-blue-900 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-800 transition-colors duration-300 text-center">
                                        Daftar Sekarang
                                    </a>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section id="home" class="bg-gradient-to-br from-blue-900 via-blue-800 to-blue-700 text-white py-16 md:py-24">
            <div class="container mx-auto px-4">
                <div class="flex flex-col md:flex-row items-center justify-between gap-12">
                    <div class="md:w-1/2">
                        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 leading-tight">
                            Selamat Datang di
                            <span class="text-yellow-400">PMB Mandiri</span>
                        </h1>
                        <p class="text-xl mb-8 text-blue-100">
                            Sistem Pendaftaran Mahasiswa Baru secara online yang mudah, cepat, dan terpercaya.
                            Daftarkan diri Anda sekarang untuk bergabung dengan institusi pendidikan terbaik.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="bg-white text-blue-900 font-bold py-3 px-8 rounded-lg hover:bg-gray-100 transition-all duration-300 transform hover:-translate-y-1 text-center">
                                    Lanjut ke Dashboard
                                </a>
                            @else
                                <a href="{{ route('register') }}" class="bg-yellow-400 text-blue-900 font-bold py-3 px-8 rounded-lg hover:bg-yellow-500 transition-all duration-300 transform hover:-translate-y-1 text-center shadow-lg">
                                    Daftar Sekarang
                                </a>
                                <a href="{{ route('login') }}" class="bg-transparent border-2 border-white text-white font-bold py-3 px-8 rounded-lg hover:bg-white hover:text-blue-900 transition-all duration-300 transform hover:-translate-y-1 text-center">
                                    Masuk
                                </a>
                            @endauth
                        </div>
                    </div>
                    <div class="md:w-1/2">
                        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 md:p-8 border border-white/20">
                            <div class="grid grid-cols-2 gap-4 md:gap-6">
                                <div class="bg-white/20 p-4 md:p-6 rounded-xl">
                                    <div class="text-2xl md:text-3xl font-bold mb-2">500+</div>
                                    <div class="text-sm md:text-base text-blue-100">Mahasiswa Terdaftar</div>
                                </div>
                                <div class="bg-white/20 p-4 md:p-6 rounded-xl">
                                    <div class="text-2xl md:text-3xl font-bold mb-2">20+</div>
                                    <div class="text-sm md:text-base text-blue-100">Program Studi</div>
                                </div>
                                <div class="bg-white/20 p-4 md:p-6 rounded-xl">
                                    <div class="text-2xl md:text-3xl font-bold mb-2">24/7</div>
                                    <div class="text-sm md:text-base text-blue-100">Layanan Online</div>
                                </div>
                                <div class="bg-white/20 p-4 md:p-6 rounded-xl">
                                    <div class="text-2xl md:text-3xl font-bold mb-2">100%</div>
                                    <div class="text-sm md:text-base text-blue-100">Proses Digital</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section id="features" class="py-16 bg-gray-50">
            <div class="container mx-auto px-4">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-blue-900 mb-4">Fitur Unggulan</h2>
                    <p class="text-gray-600 max-w-2xl mx-auto text-lg">
                        Sistem PMB Mandiri dilengkapi dengan berbagai fitur untuk memudahkan proses pendaftaran
                    </p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Feature 1 -->
                    <div class="bg-white rounded-xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100">
                        <div class="w-16 h-16 bg-blue-50 rounded-full flex items-center justify-center mb-6">
                            <svg class="w-8 h-8 text-blue-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-blue-900 mb-3">Keamanan Terjamin</h3>
                        <p class="text-gray-600">
                            Data pribadi Anda dilindungi dengan sistem keamanan tingkat tinggi dan enkripsi end-to-end.
                        </p>
                    </div>
                    
                    <!-- Feature 2 -->
                    <div class="bg-white rounded-xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100">
                        <div class="w-16 h-16 bg-blue-50 rounded-full flex items-center justify-center mb-6">
                            <svg class="w-8 h-8 text-blue-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-blue-900 mb-3">Proses Cepat</h3>
                        <p class="text-gray-600">
                            Pendaftaran dapat diselesaikan dalam hitungan menit dengan antarmuka yang user-friendly.
                        </p>
                    </div>
                    
                    <!-- Feature 3 -->
                    <div class="bg-white rounded-xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100">
                        <div class="w-16 h-16 bg-blue-50 rounded-full flex items-center justify-center mb-6">
                            <svg class="w-8 h-8 text-blue-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-blue-900 mb-3">Monitoring Real-time</h3>
                        <p class="text-gray-600">
                            Pantau status pendaftaran dan pembayaran Anda secara real-time melalui dashboard pribadi.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Steps Section -->
        <section id="steps" class="py-16 bg-white">
            <div class="container mx-auto px-4">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-blue-900 mb-4">Cara Mendaftar</h2>
                    <p class="text-gray-600 max-w-2xl mx-auto text-lg">
                        Ikuti 4 langkah mudah untuk menjadi mahasiswa baru
                    </p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                    <!-- Step 1 -->
                    <div class="text-center">
                        <div class="inline-flex items-center justify-center w-12 h-12 bg-yellow-400 text-blue-900 rounded-full font-bold text-xl mb-4">
                            1
                        </div>
                        <h3 class="text-xl font-bold text-blue-900 mb-3">Registrasi Akun</h3>
                        <p class="text-gray-600">
                            Buat akun dengan mengisi data diri dan email yang valid
                        </p>
                    </div>
                    
                    <!-- Step 2 -->
                    <div class="text-center">
                        <div class="inline-flex items-center justify-center w-12 h-12 bg-yellow-400 text-blue-900 rounded-full font-bold text-xl mb-4">
                            2
                        </div>
                        <h3 class="text-xl font-bold text-blue-900 mb-3">Isi Formulir</h3>
                        <p class="text-gray-600">
                            Lengkapi formulir pendaftaran dengan data pribadi dan pendidikan
                        </p>
                    </div>
                    
                    <!-- Step 4 -->
                    <div class="text-center">
                        <div class="inline-flex items-center justify-center w-12 h-12 bg-yellow-400 text-blue-900 rounded-full font-bold text-xl mb-4">
                            3
                        </div>
                        <h3 class="text-xl font-bold text-blue-900 mb-3">Pembayaran</h3>
                        <p class="text-gray-600">
                            Lakukan pembayaran biaya pendaftaran melalui metode yang tersedia
                        </p>
                    </div>
                </div>
                
                <div class="text-center">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="inline-flex items-center bg-blue-900 text-white px-8 py-3 rounded-lg font-bold hover:bg-blue-800 transition-all duration-300 transform hover:-translate-y-1 shadow-lg">
                            Lanjut ke Dashboard
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="inline-flex items-center bg-blue-900 text-white px-8 py-3 rounded-lg font-bold hover:bg-blue-800 transition-all duration-300 transform hover:-translate-y-1 shadow-lg">
                            Mulai Pendaftaran
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>
                    @endauth
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-16 bg-blue-900">
            <div class="container mx-auto px-4 text-center">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">
                    Siap Menjadi Bagian dari Komunitas Akademik Terbaik?
                </h2>
                <p class="text-xl text-blue-100 mb-8 max-w-2xl mx-auto">
                    Jangan lewatkan kesempatan untuk mengembangkan potensi Anda. Daftar sekarang dan mulailah perjalanan akademik Anda.
                </p>
                @auth
                    <a href="{{ url('/dashboard') }}" class="inline-block bg-yellow-400 text-blue-900 font-bold py-3 px-8 rounded-lg hover:bg-yellow-500 transition-all duration-300 transform hover:-translate-y-1 shadow-lg">
                        Lanjut ke Dashboard
                    </a>
                @else
                    <a href="{{ route('register') }}" class="inline-block bg-yellow-400 text-blue-900 font-bold py-3 px-8 rounded-lg hover:bg-yellow-500 transition-all duration-300 transform hover:-translate-y-1 shadow-lg">
                        Daftar Sekarang Gratis
                    </a>
                @endauth
            </div>
        </section>

        <!-- Footer -->
        <footer id="contact" class="bg-blue-900 text-white py-12">
            <div class="container mx-auto px-4">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-8">
                    <!-- Logo & Description -->
                    <div>
                        <div class="flex items-center space-x-3 mb-4">
                            <div class="w-10 h-10 rounded-lg bg-white flex items-center justify-center">
                                <span class="text-blue-900 font-bold text-xl">PMB</span>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white">PMB Mandiri</h3>
                                <p class="text-sm text-blue-200">Pendaftaran Mahasiswa Baru</p>
                            </div>
                        </div>
                        <p class="text-blue-200">
                            Sistem pendaftaran mahasiswa baru secara online yang terintegrasi dan terpercaya.
                        </p>
                    </div>
                    
                    <!-- Quick Links -->
                    <div>
                        <h4 class="text-lg font-bold text-white mb-4">Tautan Cepat</h4>
                        <ul class="space-y-2">
                            <li><a href="#home" class="text-blue-200 hover:text-yellow-400 transition-colors duration-300">Beranda</a></li>
                            <li><a href="#features" class="text-blue-200 hover:text-yellow-400 transition-colors duration-300">Fitur</a></li>
                            <li><a href="#steps" class="text-blue-200 hover:text-yellow-400 transition-colors duration-300">Cara Daftar</a></li>
                            @auth
                                <li><a href="{{ url('/dashboard') }}" class="text-blue-200 hover:text-yellow-400 transition-colors duration-300">Dashboard</a></li>
                            @else
                                <li><a href="{{ route('login') }}" class="text-blue-200 hover:text-yellow-400 transition-colors duration-300">Masuk</a></li>
                                <li><a href="{{ route('register') }}" class="text-blue-200 hover:text-yellow-400 transition-colors duration-300">Daftar</a></li>
                            @endauth
                        </ul>
                    </div>
                    
                    <!-- Contact Info -->
                    <div>
                        <h4 class="text-lg font-bold text-white mb-4">Kontak Kami</h4>
                        <ul class="space-y-3 text-blue-200">
                            <li class="flex items-start space-x-3">
                                <svg class="w-5 h-5 text-yellow-400 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                <span>info@pmb-mandiri.ac.id</span>
                            </li>
                            <li class="flex items-start space-x-3">
                                <svg class="w-5 h-5 text-yellow-400 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                <span>(021) 1234-5678</span>
                            </li>
                        </ul>
                    </div>
                    
                    <!-- Hours -->
                    <div>
                        <h4 class="text-lg font-bold text-white mb-4">Jam Operasional</h4>
                        <p class="text-blue-200 mb-2">Senin - Jumat: 08:00 - 17:00</p>
                        <p class="text-blue-200">Sabtu: 08:00 - 12:00</p>
                    </div>
                </div>
                
                <div class="border-t border-blue-800 pt-8 text-center text-blue-200">
                    <p>&copy; {{ date('Y') }} PMB Mandiri. Hak cipta dilindungi undang-undang.</p>
                </div>
            </div>
        </footer>

        <!-- JavaScript -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Mobile menu toggle
                const mobileMenuButton = document.getElementById('mobile-menu-button');
                const mobileMenu = document.getElementById('mobile-menu');
                
                if (mobileMenuButton && mobileMenu) {
                    mobileMenuButton.addEventListener('click', function() {
                        mobileMenu.classList.toggle('hidden');
                    });
                    
                    // Close mobile menu when clicking outside
                    document.addEventListener('click', function(event) {
                        if (!mobileMenuButton.contains(event.target) && !mobileMenu.contains(event.target)) {
                            mobileMenu.classList.add('hidden');
                        }
                    });
                }
                
                // Close mobile menu when clicking a link
                const mobileLinks = mobileMenu.querySelectorAll('a');
                mobileLinks.forEach(link => {
                    link.addEventListener('click', function() {
                        mobileMenu.classList.add('hidden');
                    });
                });
                
                // Smooth scroll for anchor links
                document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                    anchor.addEventListener('click', function (e) {
                        if (this.getAttribute('href') === '#') return;
                        
                        e.preventDefault();
                        const targetId = this.getAttribute('href');
                        const targetElement = document.querySelector(targetId);
                        
                        if (targetElement) {
                            window.scrollTo({
                                top: targetElement.offsetTop - 80,
                                behavior: 'smooth'
                            });
                        }
                    });
                });
                
                // Add scroll animation for sections
                const observerOptions = {
                    threshold: 0.1,
                    rootMargin: '0px 0px -50px 0px'
                };
                
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('opacity-100', 'translate-y-0');
                            entry.target.classList.remove('opacity-0', 'translate-y-8');
                        }
                    });
                }, observerOptions);
                
                // Observe sections for animation
                const sections = document.querySelectorAll('#features, #steps');
                sections.forEach(section => {
                    section.classList.add('opacity-0', 'translate-y-8', 'transition-all', 'duration-700');
                    observer.observe(section);
                });
            });
        </script>
    </body>
</html>