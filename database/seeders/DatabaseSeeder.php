<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Jenis;
use App\Models\jenberita;
use App\Models\news;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // ================= ADMIN =================
        User::create([
            'name' => 'Paguh',
            'username' => 'paguh',
            'email' => 'paguh2015@gmail.com',
            'password' => bcrypt('1234'),
            'is_admin' => true,
            'is_superadmin' => true,
        ]);

        User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('1234'),
            'is_admin' => true,
        ]);

        User::create([
            'name' => 'Super Admin',
            'username' => 'superadmin',
            'email' => 'superadmin@gmail.com',
            'password' => bcrypt('1234'),
            'is_superadmin' => true,
        ]);

        // ================= PEMILIK KOS =================
        User::create([
            'name' => 'Pemilik Kos',
            'username' => 'pemilik',
            'email' => 'pemilik@gmail.com',
            'password' => bcrypt('1234'),
            'is_pemilik' => true,
        ]);

        // ================= PENCARI KOS =================
        User::create([
            'name' => 'Pencari Kos',
            'username' => 'pencari',
            'email' => 'pencari@gmail.com',
            'password' => bcrypt('1234'),
            'is_pencari' => true,
        ]);

        // USER RANDOM
        User::factory(2)->create();

        // ================= JENIS KOS =================
        Jenis::insert([
            ['name' => 'Kos Laki Laki', 'slug' => 'kos-laki-laki'],
            ['name' => 'Kos Perempuan', 'slug' => 'kos-perempuan'],
            ['name' => 'Kos Campur', 'slug' => 'kos-campur'],
        ]);

        // ================= JENIS BERITA =================
        jenberita::insert([
            ['name' => 'Universitas', 'slug' => 'universitas'],
            ['name' => 'Wisata', 'slug' => 'wisata'],
            ['name' => 'Kuliner', 'slug' => 'kuliner'],
        ]);

        // ================= BERITA =================
        news::factory(3)->create();
    }
}
