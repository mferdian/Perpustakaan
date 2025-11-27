@extends('layouts.admin')

@section('title', $buku->judul_buku)

@section('content')
<div class="mb-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">{{ $buku->judul_buku }}</h1>
            <p class="text-gray-600">Detail informasi buku</p>
        </div>
        <div class="mt-4 md:mt-0 flex space-x-2">
            <a href="{{ route('admin.buku.edit', $buku->id) }}"
               class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                <i class="fas fa-edit mr-2"></i>Edit
            </a>
            <a href="{{ route('admin.buku.index') }}"
               class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Book Information -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800">Informasi Buku</h3>

            <div class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Judul Buku</p>
                        <p class="font-medium text-gray-800">{{ $buku->judul_buku }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Status</p>
                        <p class="font-medium">
                            @if($buku->status_buku)
                                <span class="text-green-600">Aktif</span>
                            @else
                                <span class="text-red-600">Non-aktif</span>
                            @endif
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Pengarang</p>
                        <p class="font-medium text-gray-800">{{ $buku->nama_pengarang }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Penerbit</p>
                        <p class="font-medium text-gray-800">{{ $buku->nama_penerbit }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Tanggal Terbit</p>
                        <p class="font-medium text-gray-800">{{ $buku->tgl_terbit->format('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Usia Buku</p>
                        <p class="font-medium text-gray-800">
                            {{ $buku->tgl_terbit->diffInYears(now()) }} tahun
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Peminjaman History -->
        <div class="bg-white rounded-lg shadow-md p-6 mt-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800">Riwayat Peminjaman</h3>

            @if($buku->detilPeminjaman->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Peminjam</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Tanggal Pinjam</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($buku->detilPeminjaman->take(5) as $detail)
                            <tr>
                                <td class="px-4 py-2">{{ $detail->peminjaman->peminjam->nama_peminjam }}</td>
                                <td class="px-4 py-2">{{ $detail->peminjaman->tgl_pesan->format('d M Y') }}</td>
                                <td class="px-4 py-2">
                                    @if($detail->peminjaman->status_pinjaman)
                                        <span class="text-green-600 text-xs">Disetujui</span>
                                    @else
                                        <span class="text-yellow-600 text-xs">Menunggu</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($buku->detilPeminjaman->count() > 5)
                    <p class="text-sm text-gray-500 mt-2">
                        Menampilkan 5 dari {{ $buku->detilPeminjaman->count() }} peminjaman
                    </p>
                @endif
            @else
                <p class="text-gray-500 text-center py-4">Belum ada riwayat peminjaman</p>
            @endif
        </div>
    </div>

    <!-- Sidebar Stats -->
    <div class="space-y-6">
        <!-- Quick Stats -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h4 class="font-semibold text-gray-800 mb-4">Statistik</h4>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Total Peminjaman</span>
                    <span class="font-semibold text-blue-600">
                        {{ $buku->detilPeminjaman->count() }}
                    </span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Status</span>
                    <span class="font-semibold {{ $buku->status_buku ? 'text-green-600' : 'text-red-600' }}">
                        {{ $buku->status_buku ? 'Aktif' : 'Non-aktif' }}
                    </span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Terakhir Diupdate</span>
                    <span class="text-xs text-gray-500">
                        {{ $buku->updated_at->format('d M Y') }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h4 class="font-semibold text-gray-800 mb-4">Aksi Cepat</h4>
            <div class="space-y-2">
                <a href="{{ route('admin.buku.edit', $buku->id) }}"
                   class="block w-full text-center bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-700 transition text-sm">
                    <i class="fas fa-edit mr-2"></i>Edit Buku
                </a>
                @if($buku->detilPeminjaman->count() == 0)
                <form action="{{ route('admin.buku.destroy', $buku->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            onclick="return confirm('Yakin ingin menghapus buku ini?')"
                            class="block w-full text-center bg-red-600 text-white py-2 px-4 rounded-lg hover:bg-red-700 transition text-sm">
                        <i class="fas fa-trash mr-2"></i>Hapus Buku
                    </button>
                </form>
                @else
                <button disabled
                        class="block w-full text-center bg-gray-400 text-white py-2 px-4 rounded-lg text-sm cursor-not-allowed"
                        title="Tidak dapat dihapus karena ada riwayat peminjaman">
                    <i class="fas fa-trash mr-2"></i>Hapus Buku
                </button>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
