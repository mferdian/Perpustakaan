<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Peminjam extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'peminjams';

    protected $fillable = [
        'nama_peminjam',
        'tgl_daftar',
        'user_peminjam',
        'pass_peminjam',
        'foto_peminjam',
    ];

    protected $hidden = [
        'pass_peminjam',
    ];

    public function getAuthPassword()
    {
        return $this->pass_peminjam;
    }

    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'id_peminjam');
    }
}
