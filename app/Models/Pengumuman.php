<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    protected $table = 'pengumumans';

    protected $fillable = [
        'user_id',
        'kategori_id',
        'judul',
        'isi',
        'gambar',
        'pemenang_atau_pembicara',
        'tanggal_terbit',
        'kuota',
        'biaya',
        'info_pembayaran',
        'bisa_daftar',
        'is_pinned',
        'batas_daftar',
        'status',
    ];

    protected $casts = [
        'tanggal_terbit' => 'date',
        'batas_daftar' => 'date',
        'bisa_daftar' => 'boolean',
        'is_pinned' => 'boolean',
        'biaya' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function pendaftarans()
    {
        return $this->hasMany(Pendaftaran::class);
    }

    public function bookmarks()
    {
        return $this->hasMany(Bookmark::class);
    }

    public function apresiasis()
    {
        return $this->hasMany(Apresiasi::class);
    }
}