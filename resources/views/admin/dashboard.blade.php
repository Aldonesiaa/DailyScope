@extends('layouts.admin')

@section('title', 'Admin Dashboard - DailyScope')

@section('content')
<div class="admin-dashboard">
    <div class="stats-cards">
        <div class="stat-card">
            <h3>Total Pengguna</h3>
            <div class="number">{{ $totalUsers }}</div>
        </div>
        <div class="stat-card">
            <h3>Total Berita</h3>
            <div class="number">{{ $totalBerita }}</div>
        </div>
        <div class="stat-card">
            <h3>Total Komentar</h3>
            <div class="number">{{ $totalKomentar }}</div>
        </div>
    </div>

    <div class="recent-activity">
        <h3>Riwayat Login Terbaru</h3>
        <div class="activity-list">
            @foreach($recentLogins as $login)
            <div class="activity-item">
                <span class="user">{{ $login->user->name }}</span>
                <span class="time">{{ $login->login_at->diffForHumans() }}</span>
                <span class="ip">{{ $login->ip_address }}</span>
            </div>
            @endforeach
        </div>
    </div>

    <div class="quick-actions">
        <a href="{{ route('admin.berita.index') }}" class="btn btn-primary">Kelola Berita</a>
        <a href="{{ route('admin.analytics') }}" class="btn btn-primary">Analytics</a>
        <a href="{{ route('admin.cetak-berita') }}" target="_blank" class="btn btn-secondary">Cetak Berita</a>
    </div>
</div>
@endsection
