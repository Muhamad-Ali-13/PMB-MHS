<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role'
    ];

    protected $hidden = [
        'password',
    ];

    // Relasi ke calon mahasiswa
    public function calonMahasiswa()
    {
        return $this->hasOne(CalonMahasiswa::class, 'user_id');
    }

    // Relasi validasi pembayaran
    public function validatedPembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'validated_by');
    }
    
}
