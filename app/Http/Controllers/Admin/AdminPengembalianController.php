<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class AdminPengembalianController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with(['peminjam', 'detailPeminjaman.buku'])
            ->where('status_pinjam', true)
            ->whereNull('tgl_kembali')
            ->orderBy('tgl_wajibkembali', 'asc')
            ->get();

        return view('admin.pengembalian.index', compact('peminjaman'));
    }

    public function complete($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $peminjaman->update([
            'tgl_kembali' => now(),
        ]);

        return redirect()->route('admin.pengembalian.index')
            ->with('success', 'Pengembalian buku berhasil dicatat!');
    }

    public function history()
    {
        $peminjaman = Peminjaman::with(['peminjam', 'detailPeminjaman.buku'])
            ->whereNotNull('tgl_kembali')
            ->orderBy('tgl_kembali', 'desc')
           ->paginate(10);

        return view('admin.pengembalian.history', compact('peminjaman'));
    }
}
