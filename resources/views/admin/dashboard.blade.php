@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Dashboard Admin</h1>
    <p class="text-gray-600">Selamat datang, {{ Auth::guard('admin')->user()->nama_admin }}!</p>
</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
        {{ session('success') }}
    </div>
@endif

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
        <div class="flex items-center">
            <div class="bg-blue-100 p-3 rounded-lg">
                <i class="fas fa-users text-blue-600 text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-600">Total Peminjam</p>
                <h3 class="text-2xl font-bold text-gray-800">
                    {{ \App\Models\Peminjam::where('status_peminjam', true)->count() }}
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
                <p class="text-sm text-gray-600">Menunggu Persetujuan</p>
                <h3 class="text-2xl font-bold text-gray-800">
                    {{ \App\Models\Peminjaman::where('status_pinjam', false)->count() }}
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
                <p class="text-sm text-gray-600">Peminjaman Aktif</p>
                <h3 class="text-2xl font-bold text-gray-800">
                    {{ \App\Models\Peminjaman::where('status_pinjam', true)->whereNull('tgl_kembali')->count() }}
                </h3>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
        <div class="flex items-center">
            <div class="bg-purple-100 p-3 rounded-lg">
                <i class="fas fa-book text-purple-600 text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-600">Total Buku</p>
                <h3 class="text-2xl font-bold text-gray-800">
                    {{ \App\Models\Buku::count() }}
                </h3>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions & Recent Activity -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-semibold mb-4 text-gray-800">Aksi Cepat</h3>
        <div class="space-y-3">
            <a href="{{ route('admin.peminjaman.index') }}"
               class="flex items-center justify-between p-3 bg-blue-50 rounded-lg hover:bg-blue-100 transition">
                <div class="flex items-center">
                    <i class="fas fa-clipboard-list text-blue-600 mr-3"></i>
                    <div>
                        <span class="text-blue-700 font-medium block">Kelola Peminjaman</span>
                        <span class="text-blue-600 text-sm">Proses permintaan baru</span>
                    </div>
                </div>
                <i class="fas fa-chevron-right text-blue-600"></i>
            </a>
            <a href="{{ route('admin.pengembalian.index') }}"
               class="flex items-center justify-between p-3 bg-green-50 rounded-lg hover:bg-green-100 transition">
                <div class="flex items-center">
                    <i class="fas fa-exchange-alt text-green-600 mr-3"></i>
                    <div>
                        <span class="text-green-700 font-medium block">Proses Pengembalian</span>
                        <span class="text-green-600 text-sm">Konfirmasi buku kembali</span>
                    </div>
                </div>
                <i class="fas fa-chevron-right text-green-600"></i>
            </a>
        </div>
    </div>

    <!-- Recent Peminjaman -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-semibold mb-4 text-gray-800">Peminjaman Terbaru</h3>
        @php
            $recentPeminjaman = \App\Models\Peminjaman::with(['peminjam', 'detailPeminjaman'])
                ->orderBy('tgl_pesan', 'desc')
                ->limit(5)
                ->get();
        @endphp

        @if($recentPeminjaman->count() > 0)
            <div class="space-y-3">
                @foreach($recentPeminjaman as $peminjaman)
                <div class="flex items-center justify-between p-3 border border-gray-100 rounded-lg">
                    <div class="flex-1">
                        <p class="font-medium text-sm text-gray-800">{{ $peminjaman->peminjam->nama_peminjam }}</p>
                        <p class="text-xs text-gray-500">
                            {{ $peminjaman->detailPeminjaman->count() }} buku •
                            {{ $peminjaman->tgl_pesan->format('d M Y H:i') }}
                        </p>
                    </div>
                    <span class="px-2 py-1 text-xs rounded-full
                        {{ $peminjaman->status_pinjam ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                        {{ $peminjaman->status_pinjam ? 'Disetujui' : 'Menunggu' }}
                    </span>
                </div>
                @endforeach
            </div>

            <a href="{{ route('admin.peminjaman.index') }}" class="block text-center mt-4 text-green-600 hover:text-green-800 text-sm">
                Lihat Semua Peminjaman <i class="fas fa-arrow-right ml-1"></i>
            </a>
        @else
            <p class="text-gray-500 text-sm text-center py-4">Belum ada peminjaman</p>
        @endif
    </div>
</div>
@endsection
