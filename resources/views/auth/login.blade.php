@extends('layouts.auth')

@section('title', 'Masuk — '.setting('brand', 'Telaga Futsal 1'))

@section('content')
    <h2 style="font-size:1.6rem;margin-bottom:4px">Masuk ke akunmu</h2>
    <p class="text-muted" style="margin-bottom:22px">Lanjutkan pemesanan dan kelola jadwal mainmu.</p>

    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="nama@email.com">
        </div>
        <div class="field">
            <label for="password">Kata sandi</label>
            <input type="password" id="password" name="password" required autocomplete="current-password" placeholder="••••••••">
        </div>
        <label class="check" style="margin-bottom:18px">
            <input type="checkbox" name="remember" value="1"> Ingat saya
        </label>
        <button type="submit" class="btn btn-primary btn-block btn-lg">
            Masuk <x-icon name="arrow-right" :size="17" />
        </button>
    </form>

    <p class="text-center small text-muted" style="margin-top:18px">
        Belum punya akun? <a href="{{ route('register') }}" style="color:var(--brand);font-weight:700">Daftar sebagai member</a>
    </p>
@endsection
