<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $fillable = ['nama_kategori', 'warna_badge'];

    public function pengumumans()
    {
        return $this->hasMany(Pengumuman::class);
    }
}