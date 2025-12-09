@extends('layouts.app')

@section('title', 'Login - DailyScope')

@section('content')
<div class="login-container">
    <div class="card">
        <h2>Login ke DailyScope</h2>

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus>
                @error('email')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Kata Sandi</label>
                <input type="password" name="password" required>
                @error('password')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <button type="submit" class="btn-primary">Masuk</button>
            </div>

            <div class="links">
                <p>Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
                <p><a href="{{ route('password.request') }}">Lupa kata sandi?</a></p>
            </div>
        </form>
    </div>
</div>

<script>
    // Dark mode toggle
    const toggle = document.getElementById('modeToggle');
    const body = document.body;

    if (localStorage.getItem('darkMode') === 'true') {
        body.classList.add('dark-mode');
        if (toggle) toggle.textContent = '☀️ Mode Terang';
    }

    if (toggle) {
        toggle.onclick = () => {
            body.classList.toggle('dark-mode');
            const dark = body.classList.contains('dark-mode');
            toggle.textContent = dark ? '☀️ Mode Terang' : '🌙 Mode Gelap';
            localStorage.setItem('darkMode', dark);

            // Send to server if logged in
            @auth
            fetch('{{ route("settings.update") }}', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ dark_mode: dark })
            });
            @endauth
        };
    }
</script>
@endsection
