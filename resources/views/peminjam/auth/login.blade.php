@extends('layouts.app')

@section('title', 'Login Peminjam')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-md mx-auto bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-blue-600 px-6 py-4">
            <h2 class="text-xl font-semibold text-white">Login Peminjam</h2>
        </div>

        <form action="{{ route('peminjam.login') }}" method="POST" class="p-6">
            @csrf

            @if ($errors->has('login'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <p class="text-sm">{{ $errors->first('login') }}</p>
                </div>
            @endif

            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    <p class="text-sm">{{ session('success') }}</p>
                </div>
            @endif

            <!-- Username -->
            <div class="mb-4">
                <label for="user_peminjam" class="block text-gray-700 text-sm font-medium mb-2">Username</label>
                <input type="text"
                       id="user_peminjam"
                       name="user_peminjam"
                       value="{{ old('user_peminjam') }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       required
                       autofocus>
            </div>

            <!-- Password -->
            <div class="mb-6">
                <label for="pass_peminjam" class="block text-gray-700 text-sm font-medium mb-2">Password</label>
                <input type="password"
                       id="pass_peminjam"
                       name="pass_peminjam"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       required>
            </div>

            <!-- Submit Button -->
            <button type="submit"
                    class="w-full bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200">
                Login
            </button>

            <!-- Register Link -->
            <div class="text-center mt-4">
                <p class="text-gray-600 text-sm">
                    Belum punya akun?
                    <a href="{{ route('peminjam.register') }}" class="text-blue-600 hover:text-blue-800 font-medium">Daftar di sini</a>
                </p>
            </div>
        </form>
    </div>
</div>
@endsection
