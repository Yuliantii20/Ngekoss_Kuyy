<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardPemilikController extends Controller
{
    public function index()
    {
        // sementara kosong biar tidak error
        $news = collect();

        return view('dashboard.pemilik.index', compact('news'));
    }
}
