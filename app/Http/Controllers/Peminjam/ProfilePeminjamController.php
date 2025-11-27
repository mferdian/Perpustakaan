<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfilePeminjamController extends Controller
{
    public function show()
    {
        $peminjam = Auth::guard('peminjam')->user();
        return view('peminjam.profile.show', compact('peminjam'));
    }
}
