<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// Model User merepresentasikan pengguna aplikasi (Kasir/Admin)
// Menggunakan trait Authenticatable untuk integrasi dengan sistem login Laravel
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    // Kolom yang dapat diisi melalui mass-assignment (create/update)
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role', // Peran pengguna: 'admin' atau 'cashier'
    ];

    // Atribut yang harus disembunyikan saat model dikonversi ke array/JSON
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Casting tipe data otomatis
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // Password otomatis di-hash saat set
        ];
    }

    // Helper untuk mengecek apakah user adalah Admin
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
