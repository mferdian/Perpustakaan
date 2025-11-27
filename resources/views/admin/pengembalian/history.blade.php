@extends('layouts.admin')

@section('title', 'Riwayat Pengembalian')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Riwayat Pengembalian</h1>
        <p class="text-gray-600">Data lengkap semua pengembalian buku</p>
    </div>

    <!-- Filter Options -->
    <div class="bg-white rounded-lg shadow-md p-4 mb-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="flex space-x-2">
                <a href="{{ route('admin.pengembalian.history') }}"
                    class="px-4 py-2 rounded-lg {{ !request('filter') ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-700' }}">
                    Semua
                </a>
                <a href="{{ route('admin.pengembalian.history', ['filter' => 'month']) }}"
                    class="px-4 py-2 rounded-lg {{ request('filter') == 'month' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-700' }}">
                    Bulan Ini
                </a>
                <a href="{{ route('admin.pengembalian.history', ['filter' => 'week']) }}"
                    class="px-4 py-2 rounded-lg {{ request('filter') == 'week' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-700' }}">
                    Minggu Ini
                </a>
            </div>
            <div class="text-sm text-gray-600">
                Total: {{ $peminjaman->total() }} pengembalian
            </div>
        </div>
    </div>

    @if ($peminjaman->count() > 0)
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Peminjam</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Buku
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Tanggal Pinjam</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Tanggal Kembali</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($peminjaman as $pinjam)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $pinjam->peminjam->nama_peminjam }}
                                    </div>
                                    <div class="text-sm text-gray-500">{{ $pinjam->peminjam->user_peminjam }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900">
                                        {{ $pinjam->detailPeminjaman->first()->buku->judul_buku }}
                                        @if ($pinjam->detailPeminjaman->count() > 1)
                                            <span class="text-gray-500">+{{ $pinjam->detailPeminjaman->count() - 1 }} buku
                                                lainnya</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ optional($pinjam->tgl_ambil)->format('d M Y') ?? '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ optional($pinjam->tgl_kembali)->format('d M Y H:i') ?? '-' }}
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $tglKembali = $pinjam->tgl_kembali
                                            ? \Carbon\Carbon::parse($pinjam->tgl_kembali)
                                            : null;
                                        $tglWajib = $pinjam->tgl_wajib_kembali
                                            ? \Carbon\Carbon::parse($pinjam->tgl_wajib_kembali)
                                            : null;
                                        $isLate = $tglKembali && $tglWajib ? $tglKembali->gt($tglWajib) : false;
                                    @endphp


                                    @if ($isLate)
                                        <span class="px-2 py-1 text-xs bg-red-100 text-red-800 rounded-full">
                                            <i class="fas fa-exclamation-triangle mr-1"></i>Terlambat
                                        </span>
                                    @elseif ($tglKembali)
                                        {{-- Ada tanggal kembali tapi tidak terlambat --}}
                                        <span class="px-2 py-1 text-xs bg-green-100 text-green-800 rounded-full">
                                            <i class="fas fa-check mr-1"></i>Tepat Waktu
                                        </span>
                                    @else
                                        {{-- Belum kembali --}}
                                        <span class="px-2 py-1 text-xs bg-gray-100 text-gray-500 rounded-full">
                                            <i class="fas fa-hourglass-half mr-1"></i>Belum Kembali
                                        </span>
                                    @endif
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="bg-white px-6 py-4 border-t border-gray-200">
                {{ $peminjaman->links() }}
            </div>
        </div>
    @else
        <div class="bg-white rounded-lg shadow-md p-8 text-center">
            <i class="fas fa-history text-4xl text-gray-400 mb-4"></i>
            <h3 class="text-lg font-semibold text-gray-600 mb-2">Belum ada riwayat pengembalian</h3>
            <p class="text-gray-500">Data pengembalian akan muncul di sini.</p>
        </div>
    @endif
@endsection
