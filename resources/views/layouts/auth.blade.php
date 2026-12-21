<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masuk — '.setting('brand', 'Telaga Futsal 1'))</title>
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
    <div class="auth-wrap">
        <aside class="auth-side">
            <img src="{{ media_url(setting('homepage_image'), 'images/hero.svg') }}" alt="Lapangan futsal Telaga">
            <a href="{{ route('home') }}" class="brand" style="color:#f2fff8">
                @if (setting('logo'))
                    <img src="{{ media_url(setting('logo')) }}" alt="" style="height:36px;width:auto;object-fit:contain">
                @else
                    <span class="brand-mark">
                        <x-icon name="ball" :size="21" />
                    </span>
                @endif
                <span>{{ setting('brand', 'Telaga Futsal 1') }}<small style="color:#7fa793">Condongcatur · Sleman</small></span>
            </a>
            <div>
                <span class="hero-tag"><x-icon name="sparkles" :size="15" /> {{ setting('hero_highlight', '#MainSemakinMudah') }}</span>
                <h2>Sekarang giliranmu turun ke lapangan.</h2>
                <p>Pesan lapangan, pilih jam, bayar dengan QRIS atau tunai. Semua dalam satu tempat.</p>
            </div>
            <div style="font-size:.8rem;color:#8fb2a0">&copy; {{ date('Y') }} {{ setting('brand', 'Telaga Futsal 1') }}</div>
        </aside>

        <main class="auth-main">
            <div class="auth-card">
                <a href="{{ route('home') }}" class="brand">
                    <span class="brand-mark">
                        @if (setting('logo'))
                            <img src="{{ media_url(setting('logo'), 'images/field-a.svg') }}" alt="" style="width:20px;height:20px;object-fit:contain">
                        @else
                            <x-icon name="ball" :size="21" />
                        @endif
                    </span>
                    <span>{{ setting('brand', 'Telaga Futsal 1') }}<small>Booking lapangan online</small></span>
                </a>
                @include('partials.flash')
                @yield('content')
            </div>
        </main>
    </div>
    <script src="{{ asset('js/app.js') }}?v=1.2"></script>
</body>
</html>
