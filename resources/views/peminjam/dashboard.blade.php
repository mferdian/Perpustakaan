@extends('layouts.peminjam')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Dashboard Peminjam</h1>
        <p class="text-gray-600">Selamat datang, {{ Auth::guard('peminjam')->user()->nama_peminjam }}!</p>
    </div>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex items-center">
                <div class="bg-blue-100 p-3 rounded-lg">
                    <i class="fas fa-book text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Total Peminjaman</p>
                    <h3 class="text-2xl font-bold text-gray-800">
                        {{ \App\Models\Peminjaman::where('id_peminjam', Auth::guard('peminjam')->id())->count() }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500">
            <div class="flex items-center">
                <div class="bg-yellow-100 p-3 rounded-lg">
                    <i class="fas fa-clock text-yellow-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Sedang Diproses</p>
                    <h3 class="text-2xl font-bold text-gray-800">
                        {{ \App\Models\Peminjaman::where('id_peminjam', Auth::guard('peminjam')->id())->where('status_pinjam', false)->count() }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
            <div class="flex items-center">
                <div class="bg-green-100 p-3 rounded-lg">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Disetujui</p>
                    <h3 class="text-2xl font-bold text-gray-800">
                        {{ \App\Models\Peminjaman::where('id_peminjam', Auth::guard('peminjam')->id())->where('status_pinjam', true)->count() }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800">Aksi Cepat</h3>
            <div class="space-y-3">
                <a href="{{ route('peminjam.peminjaman.create') }}"
                    class="flex items-center justify-between p-3 bg-blue-50 rounded-lg hover:bg-blue-100 transition">
                    <div class="flex items-center">
                        <i class="fas fa-plus-circle text-blue-600 mr-3"></i>
                        <span class="text-blue-700 font-medium">Pinjam Buku Baru</span>
                    </div>
                    <i class="fas fa-chevron-right text-blue-600"></i>
                </a>
                <a href="{{ route('peminjam.buku.index') }}"
                    class="flex items-center justify-between p-3 bg-green-50 rounded-lg hover:bg-green-100 transition">
                    <div class="flex items-center">
                        <i class="fas fa-search text-green-600 mr-3"></i>
                        <span class="text-green-700 font-medium">Cari Buku</span>
                    </div>
                    <i class="fas fa-chevron-right text-green-600"></i>
                </a>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800">Peminjaman Terbaru</h3>
            @php
                $recentPeminjaman = \App\Models\Peminjaman::with('detailPeminjaman.buku')
                    ->where('id_peminjam', Auth::guard('peminjam')->id())
                    ->orderBy('tgl_pesan', 'desc')
                    ->limit(3)
                    ->get();
            @endphp

            @if ($recentPeminjaman->count() > 0)
                <div class="space-y-3">
                    @foreach ($recentPeminjaman as $peminjaman)
                        <div class="flex items-center justify-between p-2 border-b border-gray-100">
                            <div>
                                <p class="font-medium text-sm">
                                    {{ $peminjaman->detailPeminjaman->count() }} buku
                                </p>
                                <p class="text-xs text-gray-500">
                                    {{ $peminjaman->tgl_pesan->format('d M Y') }}
                                </p>
                            </div>
                            <span
                                class="px-2 py-1 text-xs rounded-full
                        {{ $peminjaman->status_pinjam ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ $peminjaman->status_pinjam ? 'Disetujui' : 'Diproses' }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-sm">Belum ada peminjaman</p>
            @endif

            <a href="{{ route('peminjam.peminjaman.index') }}"
                class="block text-center mt-4 text-blue-600 hover:text-blue-800 text-sm">
                Lihat Semua Riwayat <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
    </div>
@endsection
