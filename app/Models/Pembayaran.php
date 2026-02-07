<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $primaryKey = 'kode_pembayaran';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kode_pembayaran',
        'kode_pendaftaran',
        'kode_prodi',
        'kode_fakultas',
        'nama_lengkap',
        'jumlah_pembayaran',
        'bukti_pembayaran',
        'status',
        'validated_by',
        'validated_at',
        'rejection_reason'
    ];


    public function calonMahasiswa()
    {
        return $this->belongsTo(CalonMahasiswa::class, 'kode_pendaftaran');
    }

    public function programStudi()
    {
        return $this->belongsTo(ProgramStudi::class, 'kode_prodi');
    }

    public function fakultas()
    {
        return $this->belongsTo(Fakultas::class, 'kode_fakultas');
    }

    public function validator()
    {
        return $this->belongsTo(User::class, 'validated_by');
    }
}
