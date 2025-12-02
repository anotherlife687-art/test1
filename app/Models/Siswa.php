<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
  
    protected $table = 'siswas'; // karena nama tabelmu 'siswa', bukan 'siswas'

    protected $fillable = [
        'user_id', 'nisn', 'nama_lengkap', 'kelas',
        'tanggal_lahir', 'alamat', 'no_hp', 'email'
    ];

     public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kelas()
{
    return $this->belongsTo(Kelas::class);
}


}
