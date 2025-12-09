<?php

namespace App\Http\Controllers;

use App\Models\Komentar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        $totalKomentar = Komentar::count();

        return view('dashboard', compact('user', 'totalKomentar'));
    }

    public function profile()
    {
        $user = Auth::user();
        return view('profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'birthday' => 'required|date',
            'gender' => 'required|in:Laki-laki,Perempuan,Custom',
        ]);

        $user->update($validated);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    public function settings()
    {
        return view('pengaturan');
    }

    public function updateSettings(Request $request)
    {
        $settings = $request->only(['notifications', 'language', 'dark_mode', 'font_size']);
        session(['user_settings' => $settings]);

        return back()->with('success', 'Pengaturan berhasil disimpan!');
    }
}
