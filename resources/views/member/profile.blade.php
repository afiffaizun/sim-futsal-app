@extends('layouts.public')

@section('title', 'Profil')

@section('content')
    <div class="container" style="padding: 16px 0 48px">
    @php $user = auth()->user(); @endphp

    <div class="page-head">
        <div>
            <h1>Profil</h1>
            <p>Perbarui nama, kontak, dan kata sandi.</p>
        </div>
    </div>

    <div class="layout-split">
        <div class="card">
            <div class="card-head"><h3 style="margin:0">Data akun</h3><span class="badge badge-brand">Member</span></div>
            <div class="card-body">
                <form method="POST" action="{{ route('member.profile.update') }}">
                    @csrf
                    <div class="form-grid">
                        <div class="field full">
                            <label for="name">Nama lengkap</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="field">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                        </div>
                        <div class="field">
                            <label for="phone">Nomor HP</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}">
                        </div>
                    </div>

                    <hr>
                    <h3 style="font-size:1rem">Ubah kata sandi</h3>
                    <p class="small text-muted">Kosongkan jika tidak ingin mengganti.</p>
                    <div class="form-grid">
                        <div class="field">
                            <label for="password">Kata sandi baru</label>
                            <input type="password" id="password" name="password" minlength="6" placeholder="Minimal 6 karakter">
                        </div>
                        <div class="field">
                            <label for="password_confirmation">Konfirmasi</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" minlength="6">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan perubahan</button>
                </form>
            </div>
        </div>

        <div class="card card-pad">
            <div class="text-center">
                <span class="avatar avatar-lg" style="margin:0 auto 12px">{{ $user->initials }}</span>
                <h3 style="margin-bottom:2px">{{ $user->name }}</h3>
                <div class="small text-muted">{{ $user->email }}</div>
                <span class="badge badge-brand mt-2">Member</span>
            </div>
            <hr>
            <div class="summary-line"><span class="k">Poin</span><span class="strong">{{ number_format($user->points, 0, ',', '.') }}</span></div>
            <div class="summary-line"><span class="k">Total pesanan</span><span class="strong">{{ $user->bookings()->count() }}</span></div>
            <div class="summary-line"><span class="k">Sejak</span><span class="strong">{{ $user->created_at->translatedFormat('d M Y') }}</span></div>
        </div>
    </div>
    </div>
@endsection
