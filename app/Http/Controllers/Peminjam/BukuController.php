<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index()
    {
        $buku = Buku::where('status_buku', true)
            ->orderBy('judul_buku', 'asc')
            ->paginate(10);

        return view('peminjam.buku.index', compact('buku'));
    }

    public function show($id)
    {
        $buku = Buku::findOrFail($id);
        return view('peminjam.buku.show', compact('buku'));
    }
}
