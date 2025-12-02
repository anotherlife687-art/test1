<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mapel;
use Illuminate\Support\Str;

class MapelSlugSeeder extends Seeder
{
    public function run()
    {
        foreach (Mapel::all() as $m) {
            $m->slug = Str::slug($m->nama_mapel, '-');
            $m->save();
        }
    }
}
