@extends('layouts.admin')

@section('title', 'Edit Buku')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Edit Buku</h1>
    <p class="text-gray-600">Perbarui informasi buku</p>
</div>

<div class="bg-white rounded-lg shadow-md p-6">
    <form action="{{ route('admin.buku.update', $buku->id) }}" method="POST">
        @csrf
        @method('PUT')

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Judul Buku -->
            <div class="md:col-span-2">
                <label for="judul_buku" class="block text-sm font-medium text-gray-700 mb-2">Judul Buku *</label>
                <input type="text"
                       id="judul_buku"
                       name="judul_buku"
                       value="{{ old('judul_buku', $buku->judul_buku) }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                       required>
            </div>

            <!-- Pengarang -->
            <div>
                <label for="nama_pengarang" class="block text-sm font-medium text-gray-700 mb-2">Nama Pengarang *</label>
                <input type="text"
                       id="nama_pengarang"
                       name="nama_pengarang"
                       value="{{ old('nama_pengarang', $buku->nama_pengarang) }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                       required>
            </div>

            <!-- Penerbit -->
            <div>
                <label for="nama_penerbit" class="block text-sm font-medium text-gray-700 mb-2">Nama Penerbit *</label>
                <input type="text"
                       id="nama_penerbit"
                       name="nama_penerbit"
                       value="{{ old('nama_penerbit', $buku->nama_penerbit) }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                       required>
            </div>

            <!-- Tanggal Terbit -->
            <div>
                <label for="tgl_terbit" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Terbit *</label>
                <input type="date"
                       id="tgl_terbit"
                       name="tgl_terbit"
                       value="{{ old('tgl_terbit', $buku->tgl_terbit->format('Y-m-d')) }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                       required>
            </div>

            <!-- Status Buku -->
            <div>
                <label for="status_buku" class="block text-sm font-medium text-gray-700 mb-2">Status Buku *</label>
                <select id="status_buku"
                        name="status_buku"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                        required>
                    <option value="1" {{ old('status_buku', $buku->status_buku) == 1 ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ old('status_buku', $buku->status_buku) == 0 ? 'selected' : '' }}>Non-aktif</option>
                </select>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="mt-8 flex justify-end space-x-4">
            <a href="{{ route('admin.buku.index') }}"
               class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600 transition">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
            <button type="submit"
                    class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition flex items-center">
                <i class="fas fa-save mr-2"></i>Perbarui Buku
            </button>
        </div>
    </form>
</div>

<!-- Book Usage Information -->
@if($buku->detilPeminjaman->count() > 0)
<div class="mt-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
    <div class="flex items-start">
        <i class="fas fa-exclamation-triangle text-yellow-600 mt-1 mr-3"></i>
        <div>
            <h4 class="font-semibold text-yellow-800">Informasi Penggunaan</h4>
            <p class="text-yellow-700 text-sm mt-1">
                Buku ini telah digunakan dalam {{ $buku->detilPeminjaman->count() }} peminjaman.
                Status buku tidak dapat diubah ke non-aktif jika sedang dipinjam.
            </p>
        </div>
    </div>
</div>
@endif
@endsection
