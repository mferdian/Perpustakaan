<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Peminjam</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-blue-600 text-white shadow-md">
        <div class="container mx-auto px-4 py-3">
            <div class="flex justify-between items-center">
                <a href="{{ route('peminjam.dashboard') }}" class="text-xl font-bold">
                    <i class="fas fa-book mr-2"></i>Perpustakaan Arcadia
                </a>

                <!-- User Menu -->
                <div class="flex items-center space-x-4">
                    <span class="hidden md:inline">Halo, {{ Auth::guard('peminjam')->user()->nama_peminjam }}</span>
                    <div class="relative group">
                        <button class="flex items-center space-x-2 bg-blue-700 px-3 py-2 rounded-lg">
                            @if(Auth::guard('peminjam')->user()->foto_peminjam)
                                <img src="{{ asset('storage/' . Auth::guard('peminjam')->user()->foto_peminjam) }}"
                                     alt="Foto Profil" class="w-8 h-8 rounded-full">
                            @else
                                <i class="fas fa-user-circle text-xl"></i>
                            @endif
                            <span class="hidden md:inline"><i class="fas fa-chevron-down text-xs"></i></span>
                        </button>

                        <!-- Dropdown Menu -->
                        <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 hidden group-hover:block z-50">
                            <a href="{{ route('peminjam.profile.show') }}"
                               class="block px-4 py-2 text-gray-800 hover:bg-blue-50">
                                <i class="fas fa-user mr-2"></i>Profil
                            </a>
                            <a href="{{ route('peminjam.peminjaman.index') }}"
                               class="block px-4 py-2 text-gray-800 hover:bg-blue-50">
                                <i class="fas fa-history mr-2"></i>Riwayat Peminjaman
                            </a>
                            <form action="{{ route('peminjam.logout') }}" method="POST" class="border-t border-gray-100">
                                @csrf
                                <button type="submit"
                                        class="block w-full text-left px-4 py-2 text-gray-800 hover:bg-red-50 hover:text-red-600">
                                    <i class="fas fa-sign-out-alt mr-2"></i>Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Sidebar & Main Content -->
    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow-md min-h-screen hidden md:block">
            <nav class="p-4">
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('peminjam.dashboard') }}"
                           class="flex items-center space-x-3 px-4 py-3 text-gray-700 rounded-lg hover:bg-blue-50 hover:text-blue-600 transition {{ request()->routeIs('peminjam.dashboard') ? 'bg-blue-50 text-blue-600' : '' }}">
                            <i class="fas fa-tachometer-alt w-5"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('peminjam.buku.index') }}"
                           class="flex items-center space-x-3 px-4 py-3 text-gray-700 rounded-lg hover:bg-blue-50 hover:text-blue-600 transition {{ request()->routeIs('peminjam.buku.*') ? 'bg-blue-50 text-blue-600' : '' }}">
                            <i class="fas fa-book w-5"></i>
                            <span>Daftar Buku</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('peminjam.peminjaman.create') }}"
                           class="flex items-center space-x-3 px-4 py-3 text-gray-700 rounded-lg hover:bg-blue-50 hover:text-blue-600 transition {{ request()->routeIs('peminjam.peminjaman.create') ? 'bg-blue-50 text-blue-600' : '' }}">
                            <i class="fas fa-plus-circle w-5"></i>
                            <span>Pinjam Buku</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('peminjam.peminjaman.index') }}"
                           class="flex items-center space-x-3 px-4 py-3 text-gray-700 rounded-lg hover:bg-blue-50 hover:text-blue-600 transition {{ request()->routeIs('peminjam.peminjaman.index') && !request()->routeIs('peminjam.peminjaman.create') ? 'bg-blue-50 text-blue-600' : '' }}">
                            <i class="fas fa-history w-5"></i>
                            <span>Riwayat Peminjaman</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-6">
            <!-- Mobile Menu Button -->
            <div class="md:hidden mb-4">
                <button onclick="toggleMobileMenu()" class="bg-blue-600 text-white px-4 py-2 rounded-lg">
                    <i class="fas fa-bars"></i> Menu
                </button>
            </div>

            <!-- Mobile Menu -->
            <div id="mobileMenu" class="md:hidden bg-white shadow-lg rounded-lg p-4 mb-6 hidden">
                <div class="space-y-2">
                    <a href="{{ route('peminjam.dashboard') }}"
                       class="block px-4 py-3 text-gray-700 rounded-lg hover:bg-blue-50 {{ request()->routeIs('peminjam.dashboard') ? 'bg-blue-50 text-blue-600' : '' }}">
                        <i class="fas fa-tachometer-alt mr-3"></i>Dashboard
                    </a>
                    <a href="{{ route('peminjam.buku.index') }}"
                       class="block px-4 py-3 text-gray-700 rounded-lg hover:bg-blue-50 {{ request()->routeIs('peminjam.buku.*') ? 'bg-blue-50 text-blue-600' : '' }}">
                        <i class="fas fa-book mr-3"></i>Daftar Buku
                    </a>
                    <a href="{{ route('peminjam.peminjaman.create') }}"
                       class="block px-4 py-3 text-gray-700 rounded-lg hover:bg-blue-50 {{ request()->routeIs('peminjam.peminjaman.create') ? 'bg-blue-50 text-blue-600' : '' }}">
                        <i class="fas fa-plus-circle mr-3"></i>Pinjam Buku
                    </a>
                    <a href="{{ route('peminjam.peminjaman.index') }}"
                       class="block px-4 py-3 text-gray-700 rounded-lg hover:bg-blue-50 {{ request()->routeIs('peminjam.peminjaman.index') && !request()->routeIs('peminjam.peminjaman.create') ? 'bg-blue-50 text-blue-600' : '' }}">
                        <i class="fas fa-history mr-3"></i>Riwayat Peminjaman
                    </a>
                </div>
            </div>

            <!-- Page Content -->
            @yield('content')
        </main>
    </div>

    <!-- Scripts -->
    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        }
    </script>
    @stack('scripts')
</body>
</html>
