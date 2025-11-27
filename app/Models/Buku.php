<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Buku extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul_buku',
        'tgl_terbit',
        'nama_pengarang',
        'status_buku',
        'nama_penerbit',
    ];

    protected $casts = [
        'tgl_terbit' => 'datetime',
    ];

    public function detilPeminjaman(): HasMany
    {
        return $this->hasMany(DetailPeminjaman::class, 'id_buku');
    }
}
