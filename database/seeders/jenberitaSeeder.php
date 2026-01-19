<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\JenBerita;

class JenBeritaSeeder extends Seeder
{
    public function run()
    {
        $data = ['Wisata', 'Kuliner', 'Universitas'];

        foreach ($data as $item) {
            JenBerita::create([
                'name' => $item,
                'slug' => Str::slug($item),
            ]);
        }
    }
}
