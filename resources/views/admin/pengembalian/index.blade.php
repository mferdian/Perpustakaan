@extends('layouts.admin')

@section('title', 'Pengembalian Buku')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Pengembalian Buku</h1>
        <p class="text-gray-600">Konfirmasi pengembalian buku dari peminjam</p>
    </div>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if ($peminjaman->count() > 0)
        <div class="space-y-6">
            @foreach ($peminjaman as $pinjam)
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="border-b border-gray-200 px-6 py-4 bg-gray-50">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800">{{ $pinjam->peminjam->nama_peminjam }}</h3>
                                <p class="text-sm text-gray-600">
                                    Disetujui: {{ $pinjam->tgl_pesan?->format('d M Y') ?? '-' }} •
                                    Batas:{{ $pinjam->tgl_kembali?->format('d M Y') ?? '-' }}
                                </p>
                            </div>
                            <div class="mt-2 md:mt-0">
                                @php
                                    // Cek apakah tgl_wajibkembali tidak null
                                    $isLate = $pinjam->tgl_wajibkembali?->lt(now()) ?? false;
                                @endphp

                                @if ($isLate)
                                    <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm font-medium">
                                        <i class="fas fa-exclamation-triangle mr-1"></i>Terlambat
                                    </span>
                                @elseif($pinjam->tgl_wajibkembali)
                                    <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium">
                                        <i class="fas fa-check mr-1"></i>Tepat Waktu
                                    </span>
                                @else
                                    <span class="px-3 py-1 bg-gray-100 text-gray-600 rounded-full text-sm font-medium">
                                        <i class="fas fa-info-circle mr-1"></i>Tanggal belum ditentukan
                                    </span>
                                @endif
                            </div>

                        </div>
                    </div>

                    <div class="p-6">
                        <h4 class="font-medium text-gray-700 mb-3">Buku yang Dipinjam:</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-4">
                            @foreach ($pinjam->detailPeminjaman as $detail)
                                <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                                    <div class="flex-1">
                                        <p class="font-medium text-gray-800">{{ $detail->buku->judul_buku }}</p>
                                        <p class="text-sm text-gray-600">{{ $detail->buku->nama_pengarang }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex justify-end space-x-3">
                            <a href="{{ route('admin.peminjaman.show', $pinjam->id) }}"
                                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition text-sm">
                                <i class="fas fa-eye mr-1"></i>Detail Peminjaman
                            </a>
                            <form action="{{ route('admin.pengembalian.complete', $pinjam->id) }}" method="POST">
                                @csrf
                                <button type="submit" onclick="return confirm('Konfirmasi pengembalian buku?')"
                                    class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition text-sm">
                                    <i class="fas fa-check-circle mr-1"></i>Konfirmasi Kembali
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-lg shadow-md p-8 text-center">
            <i class="fas fa-exchange-alt text-4xl text-gray-400 mb-4"></i>
            <h3 class="text-lg font-semibold text-gray-600 mb-2">Tidak ada pengembalian menunggu</h3>
            <p class="text-gray-500">Semua buku telah dikembalikan.</p>
        </div>
    @endif
@endsection
