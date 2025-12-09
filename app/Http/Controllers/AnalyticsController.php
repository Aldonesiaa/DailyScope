<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    public function index()
    {
        $totalPembaca = Berita::sum('view');
        $beritaPopuler = Berita::orderBy('view', 'desc')->first();

        return view('analytics', compact('totalPembaca', 'beritaPopuler'));
    }
}
