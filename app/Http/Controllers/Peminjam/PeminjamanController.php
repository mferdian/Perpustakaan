<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\DetailPeminjaman;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with(['detailPeminjaman.buku', 'admin'])
            ->where('id_peminjam', Auth::guard('peminjam')->id())
            ->orderBy('tgl_pesan', 'desc')
            ->get();

        return view('peminjam.peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        $buku = Buku::where('status_buku', true)->get();
        return view('peminjam.peminjaman.create', compact('buku'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'buku' => 'required|array|min:1',
            'buku.*' => 'exists:bukus,id',
        ]);

        DB::transaction(function () use ($request) {
            $peminjaman = Peminjaman::create([
                'id_peminjam' => Auth::guard('peminjam')->id(),
                'id_admin' => 1,
                'tgl_pesan' => now(),
                'tgl_wajib_kembali' => now()->addDays(3),
                'status_pinjam' => false,
            ]);

            foreach ($request->buku as $id_buku) {
                DetailPeminjaman::create([
                    'kode_pinjaman' => $peminjaman->id,
                    'id_buku' => $id_buku,
                ]);
                Buku::where('id', $id_buku)->update(['status_buku' => false]);
            }
        });

        return redirect()->route('peminjam.peminjaman.index')
            ->with('success', 'Pemesanan buku berhasil dibuat! Menunggu persetujuan admin.');
    }

    public function show($id)
    {
        $peminjaman = Peminjaman::with(['detailPeminjaman.buku', 'admin'])
            ->where('id_peminjam', Auth::guard('peminjam')->id())
            ->findOrFail($id);

        return view('peminjam.peminjaman.show', compact('peminjaman'));
    }
}
