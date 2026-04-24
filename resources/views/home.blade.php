<x-app-layout>
    <div class="bg-gradient-to-br from-blue-500 to-purple-600 min-h-screen flex items-center justify-center">
        <div class="bg-white rounded-lg shadow-2xl p-8 max-w-4xl w-full mx-4">
            <div class="flex flex-col lg:flex-row items-center">
                <!-- Logo Section -->
                <div class="lg:w-1/2 text-center lg:text-left mb-8 lg:mb-0">
                    <img src="{{ asset('images/rgi-logo.svg') }}" alt="RGI Logo" class="h-16 w-auto mx-auto lg:mx-0 mb-6">
                    <h1 class="text-4xl lg:text-5xl font-bold text-gray-800 mb-4">Mari Mulai</h1>
                    <p class="text-lg text-gray-600 mb-6">Selamat datang di Ujian POS - Sistem Point of Sale sederhana</p>
                </div>

                <!-- Navigation Section -->
                <div class="lg:w-1/2 lg:pl-8">
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h2 class="text-2xl font-semibold text-gray-800 mb-4">Menu Utama</h2>
                        <div class="space-y-4">
                            <a href="{{ route('suppliers.index') }}" class="block bg-blue-500 hover:bg-blue-600 text-white text-center py-3 px-6 rounded-lg transition duration-300">
                                Kelola Supplier
                            </a>
                            <a href="{{ route('sales.index') }}" class="block bg-green-500 hover:bg-green-600 text-white text-center py-3 px-6 rounded-lg transition duration-300">
                                Kelola Penjualan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
                max-height: 200px;
            }
        }
    </style>
</head>
<body>
    <div class="welcome-header">
        <img src="{{ asset('images/kgi-logo.svg') }}" alt="KGI Logo">
    </div>

    <div class="welcome-container">
        <div class="welcome-content">
            <div class="welcome-left">
                <h1>Mari Mulai</h1>
                <p>Dengan banyak pilihan yang tersedia, kami sarankan Anda mulai dengan fitur berikut:</p>

                <a href="{{ route('suppliers.index') }}">Kelola Supplier</a>
                <a href="{{ route('sales.index') }}">Kelola Penjualan</a>

                <div class="welcome-links">
                    <a href="https://laravel.com/docs" target="_blank">Dokumentasi</a>
                    <a href="https://laracasts.com" target="_blank">Video Tutorial</a>
                </div>

                <div class="welcome-version">
                    <strong>Ujian POS v1.0.0</strong>
                </div>
            </div>

            <div class="welcome-right">
                <img src="{{ asset('images/kgi-logo.svg') }}" alt="KGI Logo" class="logo-image">
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
