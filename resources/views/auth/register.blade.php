@extends('layouts.auth')

@section('title', 'Daftar Member — '.setting('brand', 'Telaga Futsal 1'))

@section('content')
    <h2 style="font-size:1.6rem;margin-bottom:4px">Daftar member</h2>
    <p class="text-muted" style="margin-bottom:22px">Buat akun untuk memesan lapangan, dapat poin, dan pakai voucher.</p>

    <form method="POST" action="{{ route('register.store') }}">
        @csrf
        <div class="field">
            <label for="name">Nama lengkap</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus placeholder="Nama kamu">
        </div>
        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@email.com">
        </div>
        <div class="field">
            <label for="phone">Nomor HP <span class="text-muted">(opsional)</span></label>
            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="08xx-xxxx-xxxx">
        </div>
        <div class="form-grid">
            <div class="field">
                <label for="password">Kata sandi</label>
                <input type="password" id="password" name="password" required autocomplete="new-password" placeholder="Minimal 6 karakter">
            </div>
            <div class="field">
                <label for="password_confirmation">Konfirmasi</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi kata sandi">
            </div>
        </div>
        <button type="submit" class="btn btn-primary btn-block btn-lg">
            Daftar sekarang <x-icon name="arrow-right" :size="17" />
        </button>
    </form>

    <p class="text-center small text-muted" style="margin-top:18px">
        Sudah punya akun? <a href="{{ route('login') }}" style="color:var(--brand);font-weight:700">Masuk di sini</a>
    </p>
@endsection
