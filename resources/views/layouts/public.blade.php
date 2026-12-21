<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', setting('brand', 'Telaga Futsal 1').' — Booking Lapangan Futsal Online')</title>
    <meta name="description" content="@yield('meta_description', setting('hero_description', 'Pesan lapangan futsal Telaga Futsal 1 di Condongcatur, Sleman secara online.'))">
    <link rel="icon" href="{{ asset('images/field-a.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=1.2">
    <script>
        (function () {
            try {
                var t = localStorage.getItem('tf-theme');
                if (t !== 'dark' && t !== 'light') {
                    t = 'light';
                }
                document.documentElement.setAttribute('data-theme', t);
            } catch (e) {}
        })();
    </script>
</head>
<body>
    <header class="site-header">
        <div class="container">
            <nav class="nav" aria-label="Navigasi utama">
                <div class="nav-inner">
                    <a href="{{ route('home') }}" class="brand">
                        @if (setting('logo'))
                            <img src="{{ media_url(setting('logo')) }}" alt="" style="height:36px;width:auto;object-fit:contain">
                        @else
                            <span class="brand-mark">
                                <x-icon name="ball" :size="21" />
                            </span>
                        @endif
                        <span>
                            {{ setting('brand', 'Telaga Futsal 1') }}
                            <small>Condongcatur · Sleman</small>
                        </span>
                    </a>

                    <div class="nav-links" id="nav-links">
                        @auth
                            @if (auth()->user()->isMember())
                                <a href="{{ route('member.dashboard') }}" class="{{ request()->routeIs('member.dashboard') ? 'active' : '' }}">Beranda</a>
                                <a href="{{ route('member.bookings.create') }}" class="{{ request()->routeIs('member.bookings.create') ? 'active' : '' }}">Pesan Lapangan</a>
                                <a href="{{ route('member.bookings.index') }}" class="{{ request()->routeIs('member.bookings.*') && !request()->routeIs('member.bookings.create') ? 'active' : '' }}">Riwayat Pesanan</a>
                                <a href="{{ route('member.vouchers.index') }}" class="{{ request()->routeIs('member.vouchers.*') ? 'active' : '' }}">Voucher &amp; Poin</a>
                                <a href="{{ route('member.reviews.index') }}" class="{{ request()->routeIs('member.reviews.*') ? 'active' : '' }}">Ulasan</a>
                            @else
                                 <a href="{{ route('home') }}#home" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                                <a href="{{ route('home') }}#jadwal">Jadwal</a>
                                <a href="{{ route('home') }}#lapangan">Lapangan</a>
                                <a href="{{ route('home') }}#fasilitas">Fasilitas</a>
                                <a href="{{ route('home') }}#faq">FAQ</a>
                            @endif
                        @else
                            <a href="{{ route('home') }}#home" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                            <a href="{{ route('home') }}#jadwal">Jadwal</a>
                            <a href="{{ route('home') }}#lapangan">Lapangan</a>
                            <a href="{{ route('home') }}#fasilitas">Fasilitas</a>
                            <a href="{{ route('home') }}#faq">FAQ</a>
                        @endauth
                    </div>

                    <div class="nav-actions">
                        <button type="button" class="theme-btn" data-theme-toggle aria-label="Ganti tema terang/gelap">
                            <x-icon name="sun" :size="18" class="ic-sun" />
                            <x-icon name="moon" :size="18" class="ic-moon" />
                        </button>

                        @auth
                            @php
                                $user = auth()->user();
                                $roleLabel = $user->role === 'admin' ? 'Admin' : ($user->role === 'owner' ? 'Pemilik' : 'Member');
                            @endphp
                            <div class="user-menu">
                                <button type="button" class="user-chip" data-user-menu aria-label="Menu pengguna">
                                    <span class="avatar">{{ $user->initials }}</span>
                                    <span class="name">{{ $user->name }}<span class="role" style="display:block">{{ $roleLabel }}</span></span>
                                    <x-icon name="chevron-down" :size="15" />
                                </button>
                                <div class="user-menu-panel">
                                    @if ($user->isMember())
                                        <a href="{{ route('member.profile.edit') }}"><x-icon name="user" :size="16" /> Profil Saya</a>
                                    @else
                                        <a href="{{ route('dashboard') }}"><x-icon name="grid" :size="16" /> Dashboard {{ $roleLabel }}</a>
                                        <a href="{{ route('home') }}"><x-icon name="home" :size="16" /> Halaman Utama</a>
                                    @endif
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit"><x-icon name="logout" :size="16" /> Keluar</button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Masuk</a>
                            <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar Member</a>
                        @endauth


                    </div>
                </div>
            </nav>
        </div>
    </header>

    <main>
        <div class="container" style="padding-top:18px">
            @include('partials.flash')
        </div>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-inner">
                <div>
                    <a href="{{ route('home') }}" class="brand" style="margin-bottom:14px">
                        @if (setting('logo'))
                            <img src="{{ media_url(setting('logo')) }}" alt="" style="height:36px;width:auto;object-fit:contain">
                        @else
                            <span class="brand-mark">
                                <x-icon name="ball" :size="21" />
                            </span>
                        @endif
                        <span>{{ setting('brand', 'Telaga Futsal 1') }}<small style="color:var(--muted)">Futsal · Sleman</small></span>
                    </a>
                    <p>{{ setting('address') }}</p>
                    <p style="margin:0">Buka setiap hari · {{ sprintf('%02d.00', (int) setting('open_hour', 8)) }}–{{ sprintf('%02d.00', (int) setting('close_hour', 23)) }} WIB</p>
                </div>
                <div>
                    <h5>Navigasi</h5>
                    <a href="{{ route('home') }}#jadwal">Jadwal</a>
                    <a href="{{ route('home') }}#lapangan">Lapangan</a>
                    <a href="{{ route('home') }}#fasilitas">Fasilitas</a>
                    <a href="{{ route('home') }}#faq">FAQ</a>
                </div>
                <div>
                    <h5>Akun</h5>
                    @auth
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                        <a href="{{ route('member.bookings.create') }}">Pesan Lapangan</a>
                        <a href="{{ route('member.bookings.index') }}">Riwayat Pesanan</a>
                    @else
                        <a href="{{ route('login') }}">Masuk</a>
                        <a href="{{ route('register') }}">Daftar Member</a>
                    @endauth
                </div>
                <div>
                    <h5>Kontak</h5>
                    <p style="margin:0 0 6px"><x-icon name="phone" :size="14" /> {{ setting('phone') }}</p>
                    <p style="margin:0 0 6px"><x-icon name="phone" :size="14" /> WhatsApp {{ setting('whatsapp') }}</p>
                    <p style="margin:0 0 6px"><x-icon name="mail" :size="14" /> {{ setting('email') }}</p>
                    <p style="margin:0 0 6px">Instagram <strong>{{ setting('instagram') }}</strong></p>
                    <p style="margin:0"><x-icon name="pin" :size="14" /> Condongcatur, Sleman, DIY</p>
                </div>
            </div>
            <div class="footer-bottom">
                <span>&copy; {{ date('Y') }} {{ setting('brand', 'Telaga Futsal 1') }}</span>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/app.js') }}?v=1.2"></script>
    @stack('scripts')
</body>
</html>
