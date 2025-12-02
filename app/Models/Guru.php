<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $fillable = [
        'user_id', 'nip', 'nama_lengkap', 'mapel_id',
        'tanggal_lahir', 'alamat', 'no_hp', 
    ];

     public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function nilais()
    {
        return $this->hasMany(Nilai::class);
    }

    // 🔹 Mapel umum (satu guru - satu mapel)
    public function mapel()
    {
        return $this->hasOne(Mapel::class, 'guru_id');
    }

    // 🔹 Mapel produktif (bisa banyak-banyak)
    public function mapelsProduktif()
    {
        return $this->belongsToMany(Mapel::class, 'guru_mapel_produktif');
    }
}
