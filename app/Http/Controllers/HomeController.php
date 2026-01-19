<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Province;
use App\Models\jenberita;
use App\Models\news;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        return view('home', [
            "title"     => "Home",
            "active"    => "home",

            // 8 provinsi terbaru (pakai id biar aman)
            "provinces" => Province::orderBy('id', 'desc')->take(8)->get(),

            // Berita terbaru
            "news" => news::latest()
                          ->filter(request(['search', 'category', 'author']))
                          ->take(6)
                          ->get(),

            // Semua kos buat rekomendasi
            "posts" => Post::latest()
                           ->filter(request(['search', 'category', 'author']))
                           ->paginate(12)
                           ->withQueryString(),

            // PROMO NGEBUT (kos termurah atau harga < 3.5jt)
            "promoKos" => Post::orderBy('price', 'asc')
                              ->where('price', '<', 4000000)
                              ->take(15)
                              ->get(),
        ]);
    }
}