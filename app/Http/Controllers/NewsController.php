<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\News;
use App\Models\jenberita;
use App\Models\User;

class NewsController extends Controller
{
    // =========================
    // TAMPILKAN FORM CREATE
    // =========================
    public function create()
    {
        return view('dashboard.news.create', [
            'jenberita' => Jenberita::all()
        ]);
    }

    // =========================
    // SIMPAN DATA
    // =========================
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title'         => 'required',
            'jenberita_id'  => 'required',
            'image'         => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'body'          => 'required',
        ]);

        if ($request->file('image')) {
            $validatedData['image'] = $request->file('image')
                ->store('post-images', 'public');
        }

        $validatedData['slug'] = Str::slug($request->title);

        News::create($validatedData);

        return redirect('/dashboard/news')->with('success', 'Berita berhasil ditambahkan');
    }

    // =========================
    // BLOG LIST
    // =========================
    public function index()
    {
        $title = '';

        if (request('jenberita')) {
            $jenberita = Jenberita::firstWhere('slug', request('jenberita'));
            $title = ' in ' . $jenberita->name;
        }

        if (request('author')) {
            $author = User::firstWhere('username', request('author'));
            $title = ' by ' . $author->name;
        }

        return view('blog', [
            "title"  => "Semua Berita" . $title,
            "active" => 'blog',
            "news"   => News::latest()
                            ->filter(request(['search','jenberita','author']))
                            ->paginate(7)
                            ->withQueryString(),
        ]);
    }

    public function show(News $news)
    {
        return view('news', [
            "title"  => "Berita",
            "active" => 'blog',
            "news"   => $news,
        ]);
    }
}
