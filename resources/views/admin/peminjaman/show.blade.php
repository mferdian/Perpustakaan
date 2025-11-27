@extends('layouts.admin')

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
                    <h2 class="text-lg font-semibold text-gray-800">Peminjaman #{{ $peminjaman->id }}</h2>
                    <p class="text-sm text-gray-600">
                        Peminjam: <strong>{{ $peminjaman->peminjam->nama_peminjam }}</strong> •
                        Dipesan: {{ \Carbon\Carbon::parse($peminjaman->tgl_pesan)->format('d-m-Y') ?? '-' }}
                    </p>
                </div>
                <div class="mt-2 md:mt-0">
                    <span
                        class="px-3 py-1 rounded-full text-sm font-medium
                    {{ $peminjaman->status_pinjaman ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                        {{ $peminjaman->status_pinjaman ? 'Disetujui' : 'Menunggu Persetujuan' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Peminjam Information -->
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="font-medium text-gray-700 mb-3">Informasi Peminjam</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-600">Nama Lengkap</p>
                    <p class="font-medium text-gray-800">{{ $peminjaman->peminjam->nama_peminjam }}</p>
                </div>
                <div>
                    <p class="text-gray-600">Username</p>
                    <p class="font-medium text-gray-800">{{ $peminjaman->peminjam->user_peminjam }}</p>
                </div>
                <div>
                    <p class="text-gray-600">Tanggal Daftar</p>
                    <p class="font-medium text-gray-800">
                        {{ \Carbon\Carbon::parse($peminjaman->peminjam->tgl_daftar)->format('d M Y') ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-600">Status Akun</p>
                    <p class="font-medium text-gray-800">
                        @if ($peminjaman->peminjam->status_peminjam)
                            <span class="text-green-600">Aktif</span>
                        @else
                            <span class="text-red-600">Non-aktif</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <!-- Book Details -->
        <div class="p-6">
            <h3 class="font-medium text-gray-700 mb-4">Buku yang Dipinjam</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach ($peminjaman->detailPeminjaman as $detail)
                    <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                        <div class="flex justify-between items-start mb-3">
                            <h4 class="font-semibold text-gray-800 flex-1">{{ $detail->buku->judul_buku }}</h4>
                            @if (!$peminjaman->status_pinjaman)
                                <form
                                    action="{{ route('admin.peminjaman.remove-book', ['idPeminjaman' => $peminjaman->id, 'idBuku' => $detail->id_buku]) }}"
                                    method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Hapus buku dari peminjaman?')"
                                        class="text-red-600 hover:text-red-800 text-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                        <div class="space-y-1 text-sm text-gray-600">
                            <div class="flex items-center">
                                <i class="fas fa-user-edit mr-2 text-blue-500 w-4"></i>
                                <span>{{ $detail->buku->nama_pengarang }}</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-building mr-2 text-green-500 w-4"></i>
                                <span>{{ $detail->buku->nama_penerbit }}</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-calendar-alt mr-2 text-purple-500 w-4"></i>
                                <span>Terbit:
                                    {{ \Carbon\Carbon::parse($detail->buku->tgl_terbit)->format('d M Y') ?? '-' }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Dates Information -->
        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 text-sm">
                <div>
                    <p class="font-medium text-gray-700">Tanggal Pesan</p>
                    <p class="text-gray-600">{{ \Carbon\Carbon::parse($peminjaman->tgl_pesan)->format('d M Y H:i') ?? '-' }}</p>
                </div>
                <div>
                    <p class="font-medium text-gray-700">Tanggal Pengambilan</p>
                    <p class="text-gray-600">{{ \Carbon\Carbon::parse($peminjaman->tgl_ambil)->format('d-m-Y') ?? '-' }}
                    </p>
                </div>
                <div>
                    <p class="font-medium text-gray-700">Batas Pengembalian</p>
                    <p class="text-gray-600">
                        {{ \Carbon\Carbon::parse($peminjaman->tgl_wajibkembali)->format('d-m-Y') ?? '-' }}</p>
                </div>
                <div>
                    <p class="font-medium text-gray-700">Tanggal Kembali</p>
                    <p class="text-gray-600">{{ \Carbon\Carbon::parse($peminjaman->tgl_kembali)->format('d-m-Y') }}</p>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        @if (!$peminjaman->status_pinjaman)
            <div class="px-6 py-4 bg-blue-50 border-t border-blue-200">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <p class="text-sm text-blue-700">
                        <i class="fas fa-info-circle mr-1"></i>
                        Tinjau peminjaman sebelum menyetujui
                    </p>
                    <div class="flex space-x-2">
                        <form action="{{ route('admin.peminjaman.approve', $peminjaman->id) }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition">
                                <i class="fas fa-check mr-2"></i>Setujui Peminjaman
                            </button>
                        </form>
                        <form action="{{ route('admin.peminjaman.reject', $peminjaman->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin ingin menolak peminjaman ini?')"
                                class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition">
                                <i class="fas fa-times mr-2"></i>Tolak Peminjaman
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Back Button -->
    <div class="mt-6">
        <a href="{{ route('admin.peminjaman.index') }}"
            class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition inline-flex items-center">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar Peminjaman
        </a>
    </div>
@endsection
