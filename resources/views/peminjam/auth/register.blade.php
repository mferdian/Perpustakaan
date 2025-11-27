@extends('layouts.app')

@section('title', 'Daftar Peminjam')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-md mx-auto bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-blue-600 px-6 py-4">
            <h2 class="text-xl font-semibold text-white">Daftar Akun Peminjam</h2>
        </div>

        <form action="{{ route('peminjam.register') }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf

            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Nama Lengkap -->
            <div class="mb-4">
                <label for="nama_peminjam" class="block text-gray-700 text-sm font-medium mb-2">Nama Lengkap</label>
                <input type="text"
                       id="nama_peminjam"
                       name="nama_peminjam"
                       value="{{ old('nama_peminjam') }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       required>
            </div>

            <!-- Username -->
            <div class="mb-4">
                <label for="user_peminjam" class="block text-gray-700 text-sm font-medium mb-2">Username</label>
                <input type="text"
                       id="user_peminjam"
                       name="user_peminjam"
                       value="{{ old('user_peminjam') }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       required>
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label for="pass_peminjam" class="block text-gray-700 text-sm font-medium mb-2">Password</label>
                <input type="password"
                       id="pass_peminjam"
                       name="pass_peminjam"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       required>
            </div>

            <!-- Foto Profil -->
            <div class="mb-6">
                <label for="foto_peminjam" class="block text-gray-700 text-sm font-medium mb-2">Foto Profil (Opsional)</label>
                <input type="file"
                       id="foto_peminjam"
                       name="foto_peminjam"
                       accept="image/*"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <p class="text-xs text-gray-500 mt-1">Format: JPEG, PNG, JPG (Maks. 2MB)</p>
            </div>

            <!-- Submit Button -->
            <button type="submit"
                    class="w-full bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200">
                Daftar Sekarang
            </button>

            <!-- Login Link -->
            <div class="text-center mt-4">
                <p class="text-gray-600 text-sm">
                    Sudah punya akun?
                    <a href="{{ route('peminjam.login') }}" class="text-blue-600 hover:text-blue-800 font-medium">Login di sini</a>
                </p>
            </div>
        </form>
    </div>
</div>
@endsection
