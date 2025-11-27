<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DetailPeminjaman;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth as FacadesAuth;

class AdminPeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with(['peminjam', 'detailPeminjaman.buku'])
            ->where('status_pinjam', false) // DIPROSES
            ->orderBy('tgl_pesan', 'asc')
            ->get();

        return view('admin.peminjaman.index', compact('peminjaman'));
    }

    public function show($id)
    {
        $peminjaman = Peminjaman::with(['peminjam', 'detailPeminjaman.buku'])
            ->findOrFail($id);

        return view('admin.peminjaman.show', compact('peminjaman'));
    }

    public function approve(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        // Update status menjadi DISETUJUI (true)
        $peminjaman->update([
            'status_pinjam' => true,
            'id_admin' => FacadesAuth::guard('admin')->id(),
            'tgl_ambil' => now(),
        ]);

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Peminjaman disetujui!');
    }

    public function reject($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        // Hapus detail peminjaman lewat relasi (lebih aman)
        if ($peminjaman->details()->exists()) {
            $peminjaman->details()->delete();
        }

        // Hapus peminjaman
        $peminjaman->delete();

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Peminjaman ditolak dan dihapus!');
    }

    public function removeBook(Request $request, $idPeminjaman, $idBuku)
    {
        DetailPeminjaman::where('id_peminjaman', $idPeminjaman)
            ->where('id_buku', $idBuku)
            ->delete();

        return back()->with('success', 'Buku berhasil dihapus dari peminjaman.');
    }
}
