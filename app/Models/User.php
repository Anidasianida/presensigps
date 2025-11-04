<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Kolom yang bisa diisi (mass assignable).
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'nama_lengkap',
        'jabatan',
        'foto',
    ];

    /**
     * Kolom yang disembunyikan saat serialisasi (misal: JSON).
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Konversi otomatis (casting) tipe data kolom.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Helper untuk ambil URL foto profil.
     */
    public function getFotoUrlAttribute()
    {
        if ($this->foto) {
            // Menggunakan storage/public/uploads/profile
            return asset('storage/uploads/profile/' . $this->foto);
        }

        // Default placeholder
        return 'https://placehold.co/128x128/00ffff/0d1117?text=PF';
    }
}
