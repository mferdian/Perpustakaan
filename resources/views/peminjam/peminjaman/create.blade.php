@extends('layouts.peminjam')

@section('title', 'Pinjam Buku')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Pinjam Buku</h1>
    <p class="text-gray-600">Pilih buku yang ingin dipinjam</p>
</div>

@if($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
        <ul class="list-disc list-inside text-sm">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('peminjam.peminjaman.store') }}" method="POST">
    @csrf

    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h3 class="text-lg font-semibold mb-4 text-gray-800">Pilih Buku</h3>

        <!-- Book Selection -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-h-96 overflow-y-auto p-2">
            @foreach($buku as $book)
            <div class="flex items-center space-x-3 p-3 border border-gray-200 rounded-lg hover:bg-blue-50 transition">
                <input type="checkbox"
                       name="buku[]"
                       value="{{ $book->id }}"
                       id="book-{{ $book->id }}"
                       class="rounded text-blue-600 focus:ring-blue-500"
                       {{ in_array($book->id, old('buku', [])) ? 'checked' : '' }}>
                <label for="book-{{ $book->id }}" class="flex-1 cursor-pointer">
                    <div class="font-medium text-gray-800">{{ $book->judul_buku }}</div>
                    <div class="text-sm text-gray-600">{{ $book->nama_pengarang }}</div>
                </label>
            </div>
            @endforeach
        </div>

        @if($buku->count() === 0)
        <div class="text-center py-8 text-gray-500">
            <i class="fas fa-book-open text-4xl mb-3"></i>
            <p>Tidak ada buku tersedia untuk dipinjam</p>
            <a href="{{ route('peminjam.buku.index') }}" class="text-blue-600 hover:text-blue-800 mt-2 inline-block">
                Lihat Daftar Buku
            </a>
        </div>
        @endif
    </div>

    <!-- Information -->
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
        <div class="flex items-start">
            <i class="fas fa-info-circle text-yellow-600 mt-1 mr-3"></i>
            <div>
                <h4 class="font-semibold text-yellow-800">Informasi Peminjaman</h4>
                <ul class="text-yellow-700 text-sm mt-2 space-y-1">
                    <li>• Peminjaman akan diproses dalam 1x24 jam</li>
                    <li>• Masa pinjam default: 3 hari</li>
                    <li>• Pengambilan buku melalui drive-thru perpustakaan</li>
                    <li>• Pastikan memilih buku yang sesuai dengan kebutuhan</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Submit Buttons -->
    <div class="flex justify-end space-x-4">
        <a href="{{ route('peminjam.buku.index') }}"
           class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600 transition">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>

        @if($buku->count() > 0)
        <button type="submit"
                class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition flex items-center">
            <i class="fas fa-paper-plane mr-2"></i>Ajukan Peminjaman
        </button>
        @endif
    </div>
</form>

@push('scripts')
<script>
    // Auto-select book if coming from book detail page
    const urlParams = new URLSearchParams(window.location.search);
    const selectedBook = urlParams.get('buku');
    if (selectedBook) {
        document.getElementById('book-' + selectedBook).checked = true;
    }

    // Minimum 1 book validation
    document.querySelector('form').addEventListener('submit', function(e) {
        const checkedBooks = document.querySelectorAll('input[name="buku[]"]:checked');
        if (checkedBooks.length === 0) {
            e.preventDefault();
            alert('Pilih minimal 1 buku untuk dipinjam.');
        }
    });
</script>
@endpush
@endsection
