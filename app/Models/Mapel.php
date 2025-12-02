<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Mapel extends Model
{
      protected $fillable = [
        'nama_mapel',
        'kategori',
        'durasi',
        'guru_id'
    ]; 

    // 🔹 Mapel umum → satu guru
    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    // 🔹 Mapel produktif → banyak guru
    public function guruProduktif()
    {
        return $this->belongsToMany(Guru::class, 'guru_mapel_produktif');
    }

}
