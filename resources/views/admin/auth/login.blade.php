@extends('layouts.app')

@section('title', 'Login Admin')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-md mx-auto bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-green-600 px-6 py-4">
            <h2 class="text-xl font-semibold text-white">Login Admin</h2>
        </div>

        <form action="{{ route('admin.login') }}" method="POST" class="p-6">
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
                <label for="user_admin" class="block text-gray-700 text-sm font-medium mb-2">Username</label>
                <input type="text"
                       id="user_admin"
                       name="user_admin"
                       value="{{ old('user_admin') }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                       required
                       autofocus>
            </div>

            <!-- Password -->
            <div class="mb-6">
                <label for="pass_admin" class="block text-gray-700 text-sm font-medium mb-2">Password</label>
                <input type="password"
                       id="pass_admin"
                       name="pass_admin"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                       required>
            </div>

            <!-- Submit Button -->
            <button type="submit"
                    class="w-full bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition duration-200">
                Login
            </button>

            <!-- Back to Home -->
            <div class="text-center mt-4">
                <a href="{{ url('/') }}" class="text-gray-600 hover:text-gray-800 text-sm">
                    <i class="fas fa-arrow-left mr-1"></i>Kembali ke Beranda
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
