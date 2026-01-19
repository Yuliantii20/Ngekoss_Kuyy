<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use App\Models\Jenis;
use App\Models\Province;
use App\Models\Regency;
use App\Models\District;
use App\Models\Village;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Cviebrock\EloquentSluggable\Services\SlugService;

class DashboardPostController extends Controller
{
    /* ===================== INDEX ===================== */
    public function index()
    {
        return view('dashboard.posts.index', [
            'posts' => Post::where('user_id', auth()->id())->get()
        ]);
    }

    /* ===================== CREATE ===================== */
    public function create()
    {
        return view('dashboard.posts.create', [
            'jenis' => Jenis::all(),
            'provinces' => Province::all()
        ]);
    }

    /* ===================== STORE ===================== */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|max:500',
            'slug' => 'required|unique:posts',
            'jenis_id' => 'required',
            'alamat' => 'required|max:500',

            'image'  => 'image|file|max:100000',
            'image2' => 'image|file|max:100000',
            'image3' => 'image|file|max:100000',
            'image4' => 'image|file|max:100000',
            'image5' => 'image|file|max:100000',

            'body' => 'required',
            'kamar' => 'required',
            'no_hp' => 'required',
            'maps' => 'required',
            'price' => 'required',

            // Tipe kamar
            'tipekamar' => 'required',
            'listrik' => 'required',
            'air' => 'required',

            // Fasilitas kamar
            'kamarmandi' => 'required',
            'ac' => 'required',
            'kasur' => 'required',
            'lemari' => 'required',
            'meja' => 'required',

            // Fasilitas umum
            'wifi' => 'required',
            'jemur' => 'required',
            'tamu' => 'required',
            'dapur' => 'required',

            // Aturan kos
            'akses' => 'required',
            'maks' => 'required',
            'teman' => 'required',
            'hewan' => 'required',

            'rekening' => 'required',
            'bayar' => 'required',

            'province_id' => 'required',
            'regency_id' => 'required',
            'district_id' => 'required',
            'village_id' => 'required',
        ]);

        /* === UPLOAD IMAGE === */
        foreach (['image','image2','image3','image4','image5'] as $img) {
            if ($request->file($img)) {
                $validatedData[$img] = $request->file($img)->store('post-images');
            }
        }

        $validatedData['user_id'] = auth()->id();
        $validatedData['excerpt'] = Str::limit(strip_tags($request->body), 150);

        Post::create($validatedData);

        return redirect('/dashboard/posts')
            ->with('success', 'Berhasil menambahkan kost');
    }

    /* ===================== EDIT ===================== */
    public function edit(Post $post)
    {
        return view('dashboard.posts.edit', [
            'post' => $post,
            'jenis' => Jenis::all(),
            'provinces' => Province::all(),
            'regencies' => Regency::all(),
            'districts' => District::all(),
            'villages' => Village::all(),
        ]);
    }

    /* ===================== UPDATE ===================== */
    public function update(Request $request, Post $post)
    {
        $rules = [
            'name' => 'required|max:500',
            'jenis_id' => 'required',
            'alamat' => 'required|max:500',

            'image'  => 'image|file|max:100000',
            'image2' => 'image|file|max:100000',
            'image3' => 'image|file|max:100000',
            'image4' => 'image|file|max:100000',
            'image5' => 'image|file|max:100000',

            'body' => 'required',
            'kamar' => 'required',
            'no_hp' => 'required',
            'maps' => 'required',
            'price' => 'required',

            'tipekamar' => 'required',
            'listrik' => 'required',
            'air' => 'required',

            'kamarmandi' => 'required',
            'ac' => 'required',
            'kasur' => 'required',
            'lemari' => 'required',
            'meja' => 'required',

            'wifi' => 'required',
            'jemur' => 'required',
            'tamu' => 'required',
            'dapur' => 'required',

            'akses' => 'required',
            'maks' => 'required',
            'teman' => 'required',
            'hewan' => 'required',

            'rekening' => 'required',
            'bayar' => 'required',

            'province_id' => 'required',
            'regency_id' => 'required',
            'district_id' => 'required',
            'village_id' => 'required',
        ];

        if ($request->slug !== $post->slug) {
            $rules['slug'] = 'required|unique:posts';
        }

        $validatedData = $request->validate($rules);

        /* === UPDATE IMAGE (TIDAK HILANG) === */
        foreach (['image','image2','image3','image4','image5'] as $img) {
            if ($request->file($img)) {
                if ($post->$img) {
                    Storage::delete($post->$img);
                }
                $validatedData[$img] = $request->file($img)->store('post-images');
            } else {
                $validatedData[$img] = $post->$img;
            }
        }

        $validatedData['excerpt'] = Str::limit(strip_tags($request->body), 150);

        $post->update($validatedData);

        return redirect('/dashboard/posts')
            ->with('success', 'Post berhasil diperbarui');
    }

    /* ===================== DELETE ===================== */
    public function destroy(Post $post)
    {
        foreach (['image','image2','image3','image4','image5'] as $img) {
            if ($post->$img) {
                Storage::delete($post->$img);
            }
        }

        $post->delete();

        return redirect('/dashboard/posts')
            ->with('success', 'Post berhasil dihapus');
    }

    /* ===================== SLUG ===================== */
    public function checkSlug(Request $request)
    {
        $slug = SlugService::createSlug(Post::class, 'slug', $request->title);
        return response()->json(['slug' => $slug]);
    }
}
