<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fakultas extends Model
{
    protected $table = 'fakultas';
    protected $primaryKey = 'kode_fakultas';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'kode_fakultas',
        'nama_fakultas'
    ];

    public function programStudi()
    {
        return $this->hasMany(ProgramStudi::class, 'kode_fakultas');
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'kode_fakultas');
    }
}
