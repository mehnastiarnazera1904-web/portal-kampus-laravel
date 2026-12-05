<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    protected $fillable = [
        'pengumuman_id',
        'user_id',
        'nama_peserta',
        'nim',
        'prodi_kelas',
        'no_hp',
        'status_kehadiran',
        'status_pembayaran',
        'bukti_bayar',
        'metode_pembayaran',
        'kanal_pembayaran',
        'nama_pengirim',
    ];

    public function pengumuman()
    {
        return $this->belongsTo(Pengumuman::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}