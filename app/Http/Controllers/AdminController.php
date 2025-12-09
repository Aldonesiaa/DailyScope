<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\User;
use App\Models\RiwayatLogin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    public function dashboard()
    {
        $totalUsers = User::count();
        $totalBerita = Berita::count();
        $totalKomentar = \App\Models\Komentar::count();
        $recentLogins = RiwayatLogin::with('user')->latest()->take(10)->get();

        return view('admin.dashboard', compact('totalUsers', 'totalBerita', 'totalKomentar', 'recentLogins'));
    }

    public function beritaIndex()
    {
        $berita = Berita::latest()->get();
        return view('admin.berita', compact('berita'));
    }

    public function beritaStore(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|in:Internasional,Teknologi,Olahraga',
            'isi' => 'required|string',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('berita', 'public');
            $validated['foto'] = $path;
        }

        Berita::create($validated);

        return back()->with('success', 'Berita berhasil ditambahkan!');
    }

    public function beritaUpdate(Request $request, $id)
    {
        $berita = Berita::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|in:Internasional,Teknologi,Olahraga',
            'isi' => 'required|string',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            // Delete old photo if exists
            if ($berita->foto) {
                Storage::disk('public')->delete($berita->foto);
            }
            $path = $request->file('foto')->store('berita', 'public');
            $validated['foto'] = $path;
        }

        $berita->update($validated);

        return back()->with('success', 'Berita berhasil diperbarui!');
    }

    public function beritaDestroy($id)
    {
        $berita = Berita::findOrFail($id);

        if ($berita->foto) {
            Storage::disk('public')->delete($berita->foto);
        }

        $berita->delete();

        return back()->with('success', 'Berita berhasil dihapus!');
    }

    public function analytics()
    {
        $totalPembaca = Berita::sum('view');
        $beritaPopuler = Berita::orderBy('view', 'desc')->first();

        // For demonstration - you might want to create a separate table for daily visitors
        $pengunjungHarian = [
            'labels' => [],
            'data' => [],
        ];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $pengunjungHarian['labels'][] = $date;
            $pengunjungHarian['data'][] = rand(50, 200); // Demo data
        }

        return view('admin.analytics', compact('totalPembaca', 'beritaPopuler', 'pengunjungHarian'));
    }

    public function cetakBerita()
    {
        $berita = Berita::all();
        return view('admin.cetak_berita', compact('berita'));
    }
}
