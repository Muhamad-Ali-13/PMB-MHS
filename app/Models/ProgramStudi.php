<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramStudi extends Model
{
    protected $table = 'program_studi';
    protected $primaryKey = 'kode_prodi';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'kode_prodi',
        'nama_prodi',
        'kode_fakultas',
        'biaya_pendaftaran'
    ];

    public function fakultas()
    {
        return $this->belongsTo(Fakultas::class, 'kode_fakultas');
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'kode_prodi');
    }
}
