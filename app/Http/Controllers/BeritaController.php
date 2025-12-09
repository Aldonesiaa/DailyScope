<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Komentar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BeritaController extends Controller
{
    public function index(Request $request)
    {
        $query = Berita::query();

        if ($request->has('category') && $request->category !== 'semua') {
            $query->where('kategori', $request->category);
        }

        if ($request->has('search')) {
            $query->where(function($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('isi', 'like', '%' . $request->search . '%');
            });
        }

        $berita = $query->orderBy('created_at', 'desc')->get();

        if ($request->ajax()) {
            return response()->json($berita);
        }

        return view('index', compact('berita'));
    }

    public function show($id)
    {
        $berita = Berita::findOrFail($id);
        $berita->incrementView();

        $komentars = $berita->komentars()->with('user')->latest()->get();

        return view('berita_detail', compact('berita', 'komentars'));
    }

    public function storeComment(Request $request, $id)
    {
        $request->validate([
            'komentar' => 'required|string|max:1000',
        ]);

        $berita = Berita::findOrFail($id);

        $komentar = new Komentar([
            'berita_id' => $berita->id,
            'user_id' => Auth::id(),
            'nama' => Auth::user()->name,
            'email' => Auth::user()->email,
            'komentar' => $request->komentar,
        ]);

        $komentar->save();

        // Update user's comment count
        Auth::user()->increment('comments_count');

        return back()->with('success', 'Komentar berhasil ditambahkan!');
    }
}
