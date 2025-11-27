<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-green-600 text-white shadow-md">
        <div class="container mx-auto px-4 py-3">
            <div class="flex justify-between items-center">
                <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold">
                    <i class="fas fa-book mr-2"></i>Perpustakaan Arcadia - Admin
                </a>

                <!-- User Menu -->
                <div class="flex items-center space-x-4">
                    <span class="hidden md:inline">Halo, {{ Auth::guard('admin')->user()->nama_admin }}</span>
                    <div class="relative group">
                        <button class="flex items-center space-x-2 bg-green-700 px-3 py-2 rounded-lg">
                            <i class="fas fa-user-shield text-xl"></i>
                            <span class="hidden md:inline"><i class="fas fa-chevron-down text-xs"></i></span>
                        </button>

                        <!-- Dropdown Menu -->
                        <div
                            class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 hidden group-hover:block z-50">
                            <form action="{{ route('admin.logout') }}" method="POST">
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
                        <a href="{{ route('admin.dashboard') }}"
                            class="flex items-center space-x-3 px-4 py-3 text-gray-700 rounded-lg hover:bg-green-50 hover:text-green-600 transition {{ request()->routeIs('admin.dashboard') ? 'bg-green-50 text-green-600' : '' }}">
                            <i class="fas fa-tachometer-alt w-5"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.peminjaman.index') }}"
                            class="flex items-center space-x-3 px-4 py-3 text-gray-700 rounded-lg hover:bg-green-50 hover:text-green-600 transition {{ request()->routeIs('admin.peminjaman.*') ? 'bg-green-50 text-green-600' : '' }}">
                            <i class="fas fa-clipboard-list w-5"></i>
                            <span>Peminjaman Baru</span>
                            @php
                                $pendingCount = \App\Models\Peminjaman::where('status_pinjam', false)->count();
                            @endphp
                            @if ($pendingCount > 0)
                                <span
                                    class="bg-red-500 text-white text-xs px-2 py-1 rounded-full">{{ $pendingCount }}</span>
                            @endif
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.buku.index') }}"
                            class="flex items-center space-x-3 px-4 py-3 text-gray-700 rounded-lg hover:bg-green-50 hover:text-green-600 transition {{ request()->routeIs('admin.buku.*') ? 'bg-green-50 text-green-600' : '' }}">
                            <i class="fas fa-book w-5"></i>
                            <span>Kelola Buku</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.pengembalian.index') }}"
                            class="flex items-center space-x-3 px-4 py-3 text-gray-700 rounded-lg hover:bg-green-50 hover:text-green-600 transition {{ request()->routeIs('admin.pengembalian.index') ? 'bg-green-50 text-green-600' : '' }}">
                            <i class="fas fa-exchange-alt w-5"></i>
                            <span>Pengembalian</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.pengembalian.history') }}"
                            class="flex items-center space-x-3 px-4 py-3 text-gray-700 rounded-lg hover:bg-green-50 hover:text-green-600 transition {{ request()->routeIs('admin.pengembalian.history') ? 'bg-green-50 text-green-600' : '' }}">
                            <i class="fas fa-history w-5"></i>
                            <span>Riwayat</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-6">
            <!-- Mobile Menu Button -->
            <div class="md:hidden mb-4">
                <button onclick="toggleMobileMenu()" class="bg-green-600 text-white px-4 py-2 rounded-lg">
                    <i class="fas fa-bars"></i> Menu Admin
                </button>
            </div>

            <!-- Mobile Menu -->
            <div id="mobileMenu" class="md:hidden bg-white shadow-lg rounded-lg p-4 mb-6 hidden">
                <div class="space-y-2">
                    <a href="{{ route('admin.dashboard') }}"
                        class="block px-4 py-3 text-gray-700 rounded-lg hover:bg-green-50 {{ request()->routeIs('admin.dashboard') ? 'bg-green-50 text-green-600' : '' }}">
                        <i class="fas fa-tachometer-alt mr-3"></i>Dashboard
                    </a>
                    <a href="{{ route('admin.peminjaman.index') }}"
                        class="block px-4 py-3 text-gray-700 rounded-lg hover:bg-green-50 {{ request()->routeIs('admin.peminjaman.*') ? 'bg-green-50 text-green-600' : '' }}">
                        <i class="fas fa-clipboard-list mr-3"></i>Peminjaman Baru
                        @if ($pendingCount > 0)
                            <span
                                class="bg-red-500 text-white text-xs px-2 py-1 rounded-full ml-2">{{ $pendingCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.pengembalian.index') }}"
                        class="block px-4 py-3 text-gray-700 rounded-lg hover:bg-green-50 {{ request()->routeIs('admin.pengembalian.index') ? 'bg-green-50 text-green-600' : '' }}">
                        <i class="fas fa-exchange-alt mr-3"></i>Pengembalian
                    </a>
                    <a href="{{ route('admin.pengembalian.history') }}"
                        class="block px-4 py-3 text-gray-700 rounded-lg hover:bg-green-50 {{ request()->routeIs('admin.pengembalian.history') ? 'bg-green-50 text-green-600' : '' }}">
                        <i class="fas fa-history mr-3"></i>Riwayat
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
