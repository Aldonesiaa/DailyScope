@extends('layouts.app')

@section('title', 'Dashboard - DailyScope')

@section('content')
<div class="dashboard-wrapper">
    <div class="left-section">
        <div class="card">
            <h2>Profil Saya</h2>
            <div class="profile-info">
                <p><strong>Nama:</strong> {{ Auth::user()->name }}</p>
                <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
                <p><strong>Tanggal Lahir:</strong> {{ Auth::user()->birthday?->format('d F Y') ?? '-' }}</p>
                <p><strong>Gender:</strong> {{ Auth::user()->gender ?? '-' }}</p>
            </div>
            <div class="settings-btn">
                <a href="{{ route('profile') }}" class="btn small">Edit Profil</a>
                <button class="btn small" onclick="showNotification()">Notifikasi</button>
            </div>
        </div>

        <div class="card">
            <h2>Ringkasan Berita</h2>
            <div class="news-summary">
                <p>Berita Dibaca: <span>{{ Auth::user()->news_read }}</span></p>
                <p>Favorit: <span>{{ Auth::user()->favorites }}</span></p>
                <p>Komentar: <span>{{ Auth::user()->comments_count }}</span></p>
            </div>
        </div>
    </div>

    <div class="right-section">
        @if(Auth::user()->isAdmin())
        <div class="card komentar-box">
            <h3>Komentar Masuk</h3>
            <p>{{ $totalKomentar ?? 0 }}</p>
            <a href="{{ route('admin.berita.index') }}" class="btn success">Kelola Berita</a>
        </div>
        @endif
    </div>
</div>

@if(Auth::user()->isAdmin())
<div class="admin-quick-links">
    <a href="{{ route('admin.dashboard') }}" class="btn admin-btn">Admin Dashboard</a>
    <a href="{{ route('admin.analytics') }}" class="btn admin-btn">Analytics</a>
</div>
@endif
@endsection
