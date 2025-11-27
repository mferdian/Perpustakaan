@extends('layouts.admin')

@section('title', 'Kelola Peminjaman')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Kelola Peminjaman</h1>
    <p class="text-gray-600">Persetujuan permintaan peminjaman buku</p>
</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
        {{ session('success') }}
    </div>
@endif

@if($peminjaman->count() > 0)
    <div class="space-y-6">
        @foreach($peminjaman as $pinjam)
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="border-b border-gray-200 px-6 py-4 bg-gray-50">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">{{ $pinjam->peminjam->nama_peminjam }}</h3>
                        <p class="text-sm text-gray-600">
                            Dipesan: {{ $pinjam->tgl_pesan->format('d M Y H:i') }} •
                            {{ $pinjam->detailPeminjaman->count() }} buku
                        </p>
                    </div>
                    <div class="mt-2 md:mt-0 flex space-x-2">
                        <form action="{{ route('admin.peminjaman.approve', $pinjam->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit"
                                    class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition text-sm">
                                <i class="fas fa-check mr-1"></i>Setujui
                            </button>
                        </form>
                        <form action="{{ route('admin.peminjaman.reject', $pinjam->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    onclick="return confirm('Yakin ingin menolak peminjaman ini?')"
                                    class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition text-sm">
                                <i class="fas fa-times mr-1"></i>Tolak
                            </button>
                        </form>
                        <a href="{{ route('admin.peminjaman.show', $pinjam->id) }}"
                           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition text-sm">
                            <i class="fas fa-eye mr-1"></i>Detail
                        </a>
                    </div>
                </div>
            </div>

            <div class="p-6">
                <h4 class="font-medium text-gray-700 mb-3">Buku yang Dipinjam:</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    @foreach($pinjam->detailPeminjaman as $detail)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div>
                            <p class="font-medium text-gray-800">{{ $detail->buku->judul_buku }}</p>
                            <p class="text-sm text-gray-600">{{ $detail->buku->nama_pengarang }}</p>
                        </div>
                        <form action="{{ route('admin.peminjaman.remove-book', ['idPeminjaman' => $pinjam->id, 'idBuku' => $detail->id_buku]) }}"
                              method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    onclick="return confirm('Hapus buku dari peminjaman?')"
                                    class="text-red-600 hover:text-red-800 text-sm">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endforeach
    </div>
@else
    <div class="bg-white rounded-lg shadow-md p-8 text-center">
        <i class="fas fa-clipboard-check text-4xl text-gray-400 mb-4"></i>
        <h3 class="text-lg font-semibold text-gray-600 mb-2">Tidak ada peminjaman menunggu</h3>
        <p class="text-gray-500">Semua peminjaman telah diproses.</p>
    </div>
@endif
@endsection
