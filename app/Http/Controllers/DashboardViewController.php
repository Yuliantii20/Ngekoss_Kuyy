<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class DashboardViewController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Pemilik kos
        if ($user->is_pemilik) {
            return redirect('/dashboard-pemilik');
        }

        // Admin
        if ($user->is_admin) {
            return view('dashboard.index', [
                'news' => News::latest()->paginate(3)
            ]);
        }

        // User biasa / pencari
        return view('dashboard.index', [
            'news' => News::latest()->paginate(3)
        ]);
    }

    public function pemilik()
    {
        return view('dashboard.pemilik.index');
    }
}
