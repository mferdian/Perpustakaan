@extends('layouts.peminjam')

@section('title', 'Detail Peminjaman')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Detail Peminjaman</h1>
    <p class="text-gray-600">Informasi lengkap peminjaman buku</p>
</div>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <!-- Header Info -->
    <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-lg font-semibold text-gray-800">Peminjaman #{{ $peminjaman->id_peminjaman }}</h2>
                <p class="text-sm text-gray-600">
                    Dipesan: {{ $peminjaman->tgl_pesan?->format('d M Y H:i') ?? 'Belum ada tanggal' }}
                </p>
            </div>
            <div class="mt-2 md:mt-0">
                <span class="px-3 py-1 rounded-full text-sm font-medium
                    {{ $peminjaman->status_pinjam ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                    {{ $peminjaman->status_pinjam ? 'Disetujui' : 'Menunggu Persetujuan' }}
                </span>
            </div>
        </div>
    </div>

    <!-- Timeline -->
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="font-medium text-gray-700 mb-3">Timeline Peminjaman</h3>
        <div class="flex items-center space-x-4 text-sm">
            <div class="flex items-center">
                <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                <span class="ml-2 text-gray-600">Pesanan Dibuat</span>
            </div>
            <div class="flex-1 h-1 bg-gray-200"></div>
            <div class="flex items-center">
                <div class="w-3 h-3 {{ $peminjaman->status_pinjam ? 'bg-green-500' : 'bg-gray-300' }} rounded-full"></div>
                <span class="ml-2 {{ $peminjaman->status_pinjam ? 'text-gray-600' : 'text-gray-400' }}">Disetujui Admin</span>
            </div>
            <div class="flex-1 h-1 bg-gray-200"></div>
            <div class="flex items-center">
                <div class="w-3 h-3 {{ $peminjaman->tgl_kembali ? 'bg-green-500' : 'bg-gray-300' }} rounded-full"></div>
                <span class="ml-2 {{ $peminjaman->tgl_kembali ? 'text-gray-600' : 'text-gray-400' }}">Dikembalikan</span>
            </div>
        </div>
    </div>

    <!-- Book Details -->
    <div class="p-6">
        <h3 class="font-medium text-gray-700 mb-4">Buku yang Dipinjam</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($peminjaman->detailPeminjaman as $detail)
            <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                <h4 class="font-semibold text-gray-800 mb-2">{{ $detail->buku->judul_buku }}</h4>
                <div class="space-y-1 text-sm text-gray-600">
                    <div class="flex items-center">
                        <i class="fas fa-user-edit mr-2 text-blue-500 w-4"></i>
                        <span>{{ $detail->buku->nama_pengarang ?? '-' }}</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-building mr-2 text-green-500 w-4"></i>
                        <span>{{ $detail->buku->nama_penerbit ?? '-' }}</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-calendar-alt mr-2 text-purple-500 w-4"></i>
                        <span>Terbit: {{ $detail->buku->tgl_terbit?->format('d M Y') ?? 'Belum ada tanggal' }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Dates Information -->
    <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
            <div>
                <p class="font-medium text-gray-700">Tanggal Pesan</p>
                <p class="text-gray-600">{{ $peminjaman->tgl_pesan?->format('d M Y H:i') ?? 'Belum ada tanggal' }}</p>
            </div>
            <div>
                <p class="font-medium text-gray-700">Batas Pengembalian</p>
                <p class="text-gray-600">{{ $peminjaman->tgl_wajib_kembali?->format('d M Y') ?? 'Belum ada tanggal' }}</p>
            </div>
            <div>
                <p class="font-medium text-gray-700">Tanggal Kembali</p>
                <p class="text-gray-600">
                    {{ $peminjaman->tgl_kembali?->format('d M Y H:i') ?? 'Belum dikembalikan' }}
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Back Button -->
<div class="mt-6">
    <a href="{{ route('peminjam.peminjaman.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition inline-flex items-center">
        <i class="fas fa-arrow-left mr-2"></i>Kembali ke Riwayat
    </a>
</div>
@endsection
