<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Admin extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'nama_admin',
        'user_admin',
        'pass_admin',
    ];

    protected $hidden = [
        'pass_admin',
    ];

    // override default password column
    public function getAuthPassword()
    {
        return $this->pass_admin;
    }

    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'id_admin');
    }
}
