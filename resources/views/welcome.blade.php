@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="container mx-auto px-4">
    <div class="max-w-4xl mx-auto text-center py-12">
        <h1 class="text-4xl font-bold text-gray-800 mb-6">
            Selamat Datang di <span class="text-blue-600">Perpustakaan Arcadia</span>
        </h1>
        <p class="text-lg text-gray-600 mb-8">
            Sistem Drive-Thru Perpustakaan - Pinjam buku secara online, ambil dan kembalikan melalui drive-thru
        </p>

        <div class="grid md:grid-cols-2 gap-8 mt-12">
            <!-- Peminjam Card -->
            <div class="bg-white rounded-lg shadow-md p-6 border border-blue-200">
                <div class="text-blue-600 text-5xl mb-4">
                    <i class="fas fa-users"></i>
                </div>
                <h3 class="text-xl font-semibold mb-4">Untuk Peminjam</h3>
                <p class="text-gray-600 mb-6">Daftar atau login untuk meminjam buku secara online</p>
                <div class="space-y-3">
                    <a href="{{ route('peminjam.register') }}"
                       class="block w-full bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition duration-200">
                        Daftar Akun Baru
                    </a>
                    <a href="{{ route('peminjam.login') }}"
                       class="block w-full bg-white text-blue-600 border border-blue-600 py-2 px-4 rounded-lg hover:bg-blue-50 transition duration-200">
                        Login Peminjam
                    </a>
                </div>
            </div>

            <!-- Admin Card -->
            <div class="bg-white rounded-lg shadow-md p-6 border border-green-200">
                <div class="text-green-600 text-5xl mb-4">
                    <i class="fas fa-user-shield"></i>
                </div>
                <h3 class="text-xl font-semibold mb-4">Untuk Admin</h3>
                <p class="text-gray-600 mb-6">Login untuk mengelola peminjaman dan pengembalian buku</p>
                <a href="{{ route('admin.login') }}"
                   class="block w-full bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-700 transition duration-200">
                    Login Admin
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
