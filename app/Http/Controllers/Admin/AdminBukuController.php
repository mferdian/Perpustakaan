<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;

class AdminBukuController extends Controller
{
     public function index()
    {
        $buku = Buku::orderBy('judul_buku', 'asc')->get();
        return view('admin.buku.index', compact('buku'));
    }

    public function create()
    {
        return view('admin.buku.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul_buku' => 'required|string|max:150',
            'tgl_terbit' => 'required|date',
            'nama_pengarang' => 'required|string|max:100',
            'nama_penerbit' => 'required|string|max:100',
            'status_buku' => 'required|boolean',
        ]);

        Buku::create([
            'judul_buku' => $request->judul_buku,
            'tgl_terbit' => $request->tgl_terbit,
            'nama_pengarang' => $request->nama_pengarang,
            'nama_penerbit' => $request->nama_penerbit,
            'status_buku' => $request->status_buku,
        ]);

        return redirect()->route('admin.buku.index')
            ->with('success', 'Buku berhasil ditambahkan!');
    }

    public function show($id)
    {
        $buku = Buku::findOrFail($id);
        return view('admin.buku.show', compact('buku'));
    }

    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        return view('admin.buku.edit', compact('buku'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul_buku' => 'required|string|max:150',
            'tgl_terbit' => 'required|date',
            'nama_pengarang' => 'required|string|max:100',
            'nama_penerbit' => 'required|string|max:100',
            'status_buku' => 'required|boolean',
        ]);

        $buku = Buku::findOrFail($id);
        $buku->update([
            'judul_buku' => $request->judul_buku,
            'tgl_terbit' => $request->tgl_terbit,
            'nama_pengarang' => $request->nama_pengarang,
            'nama_penerbit' => $request->nama_penerbit,
            'status_buku' => $request->status_buku,
        ]);

        return redirect()->route('admin.buku.index')
            ->with('success', 'Buku berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);

        // Check if buku is being used in peminjaman
        if ($buku->detilPeminjaman()->count() > 0) {
            return redirect()->route('admin.buku.index')
                ->with('error', 'Tidak dapat menghapus buku karena sedang dipinjam!');
        }

        $buku->delete();

        return redirect()->route('admin.buku.index')
            ->with('success', 'Buku berhasil dihapus!');
    }
}
