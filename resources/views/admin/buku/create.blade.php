@extends('layouts.admin')

@section('title', 'Tambah Buku')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Tambah Buku Baru</h1>
    <p class="text-gray-600">Isi form berikut untuk menambah buku baru</p>
</div>

<div class="bg-white rounded-lg shadow-md p-6">
    <form action="{{ route('admin.buku.store') }}" method="POST">
        @csrf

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
                       value="{{ old('judul_buku') }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                       required
                       placeholder="Masukkan judul buku">
            </div>

            <!-- Pengarang -->
            <div>
                <label for="nama_pengarang" class="block text-sm font-medium text-gray-700 mb-2">Nama Pengarang *</label>
                <input type="text"
                       id="nama_pengarang"
                       name="nama_pengarang"
                       value="{{ old('nama_pengarang') }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                       required
                       placeholder="Nama pengarang">
            </div>

            <!-- Penerbit -->
            <div>
                <label for="nama_penerbit" class="block text-sm font-medium text-gray-700 mb-2">Nama Penerbit *</label>
                <input type="text"
                       id="nama_penerbit"
                       name="nama_penerbit"
                       value="{{ old('nama_penerbit') }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                       required
                       placeholder="Nama penerbit">
            </div>

            <!-- Tanggal Terbit -->
            <div>
                <label for="tgl_terbit" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Terbit *</label>
                <input type="date"
                       id="tgl_terbit"
                       name="tgl_terbit"
                       value="{{ old('tgl_terbit') }}"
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
                    <option value="1" {{ old('status_buku', 1) == 1 ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ old('status_buku') == 0 ? 'selected' : '' }}>Non-aktif</option>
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
                <i class="fas fa-save mr-2"></i>Simpan Buku
            </button>
        </div>
    </form>
</div>

<!-- Information Card -->
<div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
    <div class="flex items-start">
        <i class="fas fa-info-circle text-blue-600 mt-1 mr-3"></i>
        <div>
            <h4 class="font-semibold text-blue-800">Informasi</h4>
            <ul class="text-blue-700 text-sm mt-2 space-y-1">
                <li>• Buku dengan status "Non-aktif" tidak akan muncul di daftar buku peminjam</li>
                <li>• Pastikan data buku diisi dengan benar</li>
                <li>• Buku yang sudah digunakan dalam peminjaman tidak dapat dihapus</li>
            </ul>
        </div>
    </div>
</div>
@endsection
