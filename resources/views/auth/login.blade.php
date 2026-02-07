<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - PMB Mandiri</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .scroll-smooth {
            scroll-behavior: smooth;
        }

        .form-input:focus {
            outline: none;
            ring: 2px;
            ring-color: #1a237e;
        }
    </style>
</head>

<body
    class="bg-gray-50 font-sans scroll-smooth min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">

    <div class="w-full max-w-md">
        <!-- Logo Section -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center space-x-3 mb-4">
                <div class="w-12 h-12 rounded-xl bg-blue-900 flex items-center justify-center">
                    <span class="text-white font-bold text-xl">PMB</span>
                </div>
                <div class="text-left">
                    <h1 class="text-2xl font-bold text-blue-900">PMB Mandiri</h1>
                    <p class="text-sm text-gray-600">Pendaftaran Mahasiswa Baru</p>
                </div>
            </div>
            <h2 class="text-3xl font-bold text-gray-900">Masuk ke Akun Anda</h2>
            <p class="mt-2 text-sm text-gray-600">
                Atau
                <a href="{{ route('register') }}"
                    class="font-medium text-blue-900 hover:text-blue-800 transition-colors">
                    daftar akun baru
                </a>
            </p>
        </div>

        <!-- Session Status -->
        @if (session('status'))
            <div class="mb-4 p-4 rounded-lg bg-green-50 border border-green-200 text-green-700">
                {{ session('status') }}
            </div>
        @endif

        <!-- Error Messages -->
        @if ($errors->any())
            <div class="mb-4 p-4 rounded-lg bg-red-50 border border-red-200">
                <ul class="list-disc list-inside text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Login Form -->
        <div class="bg-white py-2 px-6 shadow-xl rounded-xl border border-gray-100">
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Address -->
                <div class="mb-6">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                        Email
                    </label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                        autocomplete="email"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 transition-colors duration-300
                                      placeholder:text-gray-400
                                      @error('email') border-red-500 focus:border-red-500 focus:ring-red-500/20 @enderror">
                    @error('email')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-6">
                    <div class="flex items-center justify-between mb-2">
                        <label for="password" class="block text-sm font-medium text-gray-700">
                            Kata Sandi
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                                class="text-sm font-medium text-blue-900 hover:text-blue-800 transition-colors">
                                Lupa kata sandi?
                            </a>
                        @endif
                    </div>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 transition-colors duration-300
                                      placeholder:text-gray-400
                                      @error('password') border-red-500 focus:border-red-500 focus:ring-red-500/20 @enderror">
                    @error('password')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="mb-6">
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="remember" id="remember_me"
                            class="rounded border-gray-300 text-blue-900 shadow-sm focus:ring-blue-900/30 
                                          checked:bg-blue-900 checked:border-blue-900
                                          transition-colors duration-300">
                        <span class="ms-3 text-sm text-gray-600">
                            Ingat saya
                        </span>
                    </label>
                </div>

                <!-- Submit Button -->
                <div>
                    <button type="submit"
                        class="w-full bg-blue-900 text-white py-3 px-4 rounded-lg font-semibold
                                       hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-900 focus:ring-offset-2
                                       transition-all duration-300 transform hover:-translate-y-0.5 active:translate-y-0
                                       disabled:opacity-50 disabled:cursor-not-allowed">
                        Masuk
                    </button>
                </div>
            </form>

            <!-- Back to Home -->
            <div class="mt-6 text-center">
                <a href="{{ url('/') }}"
                    class="inline-flex items-center text-sm font-medium text-gray-600 hover:text-blue-900 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke beranda
                </a>
            </div>
        </div>

        <!-- Footer -->
        <div class="mt-8 text-center">
            <p class="text-sm text-gray-500">
                &copy; {{ date('Y') }} PMB Mandiri. Hak cipta dilindungi.
            </p>
        </div>
    </div>

    <!-- JavaScript for form interactions -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add floating label effect
            const inputs = document.querySelectorAll('input[type="email"], input[type="password"]');

            inputs.forEach(input => {
                // Add focus styles
                input.addEventListener('focus', function() {
                    this.parentElement.classList.add('ring-2', 'ring-blue-900/20');
                });

                input.addEventListener('blur', function() {
                    this.parentElement.classList.remove('ring-2', 'ring-blue-900/20');
                });

                // Add password toggle functionality
                if (input.type === 'password') {
                    const parent = input.parentElement;
                    const toggleButton = document.createElement('button');
                    toggleButton.type = 'button';
                    toggleButton.className =
                        'absolute right-3 top-10 text-gray-400 hover:text-blue-900 transition-colors';
                    toggleButton.innerHTML = `
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        `;

                    parent.classList.add('relative');
                    input.classList.add('pr-10');
                    parent.appendChild(toggleButton);

                    toggleButton.addEventListener('click', function() {
                        const type = input.getAttribute('type') === 'password' ? 'text' :
                        'password';
                        input.setAttribute('type', type);

                        // Change icon
                        if (type === 'text') {
                            this.innerHTML = `
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                              d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L6.59 6.59m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                    </svg>
                                `;
                        } else {
                            this.innerHTML = `
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                              d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                `;
                        }
                    });
                }
            });

            // Form validation
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                const submitButton = this.querySelector('button[type="submit"]');
                submitButton.disabled = true;
                submitButton.innerHTML = `
                        <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Memproses...
                    `;
            });
        });
    </script>
</body>

</html>
