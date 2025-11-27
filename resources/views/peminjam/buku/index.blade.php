@extends('layouts.peminjam')

@section('title', 'Daftar Buku')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Daftar Buku</h1>
    <p class="text-gray-600">Pilih buku yang ingin dipinjam</p>
</div>

<!-- Search Bar -->
<div class="bg-white rounded-lg shadow-md p-4 mb-6">
    <form action="{{ route('peminjam.buku.index') }}" method="GET" class="flex gap-4">
        <div class="flex-1">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari judul buku, pengarang, atau penerbit..."
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <button type="submit"
                class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
            <i class="fas fa-search"></i> Cari
        </button>
        <a href="{{ route('peminjam.buku.index') }}"
           class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition">
            <i class="fas fa-refresh"></i> Reset
        </a>
    </form>
</div>

<!-- Books Grid -->
@if($buku->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($buku as $book)
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ $book->judul_buku }}</h3>

                <div class="space-y-2 text-sm text-gray-600 mb-4">
                    <div class="flex items-center">
                        <i class="fas fa-user-edit mr-2 text-blue-500"></i>
                        <span>{{ $book->nama_pengarang }}</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-building mr-2 text-green-500"></i>
                        <span>{{ $book->nama_penerbit }}</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-calendar-alt mr-2 text-purple-500"></i>
                        <span>{{ $book->tgl_terbit->format('d M Y') }}</span>
                    </div>
                </div>

                <div class="flex justify-between items-center">
                    <a href="{{ route('peminjam.buku.show', $book->id) }}"
                       class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        <i class="fas fa-eye mr-1"></i> Detail
                    </a>
                    <a href="{{ route('peminjam.peminjaman.create') }}?buku={{ $book->id_buku }}"
                       class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700 transition">
                        <i class="fas fa-plus mr-1"></i> Pinjam
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $buku->links() }}
    </div>
@else
    <div class="bg-white rounded-lg shadow-md p-8 text-center">
        <i class="fas fa-book-open text-4xl text-gray-400 mb-4"></i>
        <h3 class="text-lg font-semibold text-gray-600 mb-2">Tidak ada buku ditemukan</h3>
        <p class="text-gray-500">Coba gunakan kata kunci pencarian yang berbeda.</p>
    </div>
@endif
@endsection
