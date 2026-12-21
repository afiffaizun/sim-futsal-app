@php
    $user = auth()->user();
    $role = $user->role;

    if ($role === 'admin') {
        $dashboardRoute = 'admin.dashboard';
        $menuGroups = [
            [
                'label' => 'Pemesanan',
                'icon' => 'clipboard',
                'items' => [
                    ['admin.direct-order', 'wallet', 'Pesanan Langsung'],
                    ['admin.orders.index', 'clipboard', 'Semua Pesanan'],
                    ['admin.addons', 'ticket', 'Layanan Tambahan'],
                ],
            ],
            [
                'label' => 'Manajemen Penjadwalan',
                'icon' => 'calendar',
                'items' => [
                    ['admin.schedule', 'calendar', 'Jadwal Lapangan'],
                    ['admin.schedule.block', 'calendar', 'Blokir Jadwal', route('admin.schedule').'#block-form'],
                ],
            ],
            [
                'label' => 'Master Data',
                'icon' => 'users',
                'items' => [
                    ['admin.fields', 'ball', 'Data Lapangan'],
                    ['admin.members', 'users', 'Data Member'],
                    ['admin.vouchers', 'ticket', 'Data Voucher'],
                ],
            ],
            [
                'label' => 'Manajemen Konten',
                'icon' => 'image',
                'items' => [
                    ['admin.content', 'image', 'Halaman Depan'],
                    ['admin.announcements', 'megaphone', 'Pengumuman'],
                    ['admin.faqs', 'help', 'FAQ'],
                ],
            ],
            [
                'label' => 'Keuangan & Laporan',
                'icon' => 'chart',
                'items' => [
                    ['admin.report', 'chart', 'Laporan Pendapatan'],
                ],
            ],
            [
                'label' => 'Sistem',
                'icon' => 'settings',
                'items' => [
                    ['admin.logs', 'activity', 'Log Aktivitas'],
                ],
            ],
        ];
        $roleLabel = 'Admin';
    } elseif ($role === 'owner') {
        $dashboardRoute = 'owner.dashboard';
        $menuGroups = [
            [
                'label' => 'Laporan & Keuangan',
                'icon' => 'chart',
                'items' => [
                    ['owner.report', 'chart', 'Laporan Pendapatan'],
                ],
            ],
            [
                'label' => 'Kebijakan & Operasional',
                'icon' => 'settings',
                'items' => [
                    ['owner.tariffs', 'wallet', 'Atur Tarif'],
                    ['owner.hours', 'clock', 'Atur Jam Operasional'],
                    ['owner.policy', 'shield', 'Atur Kebijakan Pemesanan'],
                ],
            ],
        ];
        $roleLabel = 'Pemilik';
    } else {
        $dashboardRoute = 'member.dashboard';
        $menuGroups = [
            [
                'label' => 'Pemesanan & Aktivitas',
                'icon' => 'clipboard',
                'items' => [
                    ['member.bookings.create', 'ball', 'Pesan Lapangan'],
                    ['member.bookings.index', 'clipboard', 'Riwayat Pesanan'],
                    ['member.vouchers.index', 'ticket', 'Voucher & Poin'],
                    ['member.reviews.index', 'star', 'Ulasan'],
                ],
            ],
            [
                'label' => 'Akun',
                'icon' => 'user',
                'items' => [
                    ['member.profile.edit', 'user', 'Profil Saya'],
                ],
            ],
        ];
        $roleLabel = 'Member';
    }
@endphp
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ setting('brand', 'Telaga Futsal 1') }}</title>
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
    <div class="app-shell">
        <aside class="sidebar" id="sidebar">
            <a href="{{ route('dashboard') }}" class="brand">
                @if (setting('logo'))
                    <img src="{{ media_url(setting('logo')) }}" alt="" style="height:36px;width:auto;object-fit:contain">
                @else
                    <span class="brand-mark">
                        <x-icon name="ball" :size="21" />
                    </span>
                @endif
                <span>{{ setting('brand', 'Telaga Futsal 1') }}<small>{{ $roleLabel }} Panel</small></span>
            </a>

            <a href="{{ route($dashboardRoute) }}" class="side-link {{ request()->routeIs($dashboardRoute) ? 'active' : '' }}">
                <span class="ic"><x-icon name="grid" :size="18" /></span>
                Dashboard
            </a>

            @foreach ($menuGroups as $group)
                @php
                    $hasActiveChild = collect($group['items'])->contains(function($item) {
                        $routeName = $item[0];
                        return request()->routeIs($routeName) || request()->routeIs($routeName.'.*');
                    });
                @endphp
                <details class="side-dropdown" {{ $hasActiveChild ? 'open' : '' }}>
                    <summary class="side-dropdown-toggle {{ $hasActiveChild ? 'active-parent' : '' }}">
                        <span class="row" style="gap:11px; flex:1; min-width:0;">
                            <span class="ic"><x-icon :name="$group['icon']" :size="18" /></span>
                            <span style="overflow:hidden; text-overflow:ellipsis;">{{ $group['label'] }}</span>
                        </span>
                        <span class="chevron"><x-icon name="chevron-down" :size="14" /></span>
                    </summary>
                    <div class="side-submenu">
                        @foreach ($group['items'] as $item)
                            @php
                                $routeName = $item[0];
                                $icon = $item[1];
                                $text = $item[2];
                                $url = $item[3] ?? route($routeName);
                                $isActive = request()->routeIs($routeName) || request()->routeIs($routeName.'.*');
                            @endphp
                            <a href="{{ $url }}" class="side-link {{ $isActive ? 'active' : '' }}">
                                <span class="ic"><x-icon :name="$icon" :size="16" /></span>
                                {{ $text }}
                            </a>
                        @endforeach
                    </div>
                </details>
            @endforeach

            <div class="side-foot">
                <a href="{{ route('home') }}" class="side-link">
                    <span class="ic"><x-icon name="arrow-up-right" :size="18" /></span>
                    Lihat Situs Publik
                </a>
            </div>
        </aside>

        <div class="app-main">
            <header class="topbar">
                <div class="row">
                    <button type="button" class="theme-btn mobile-menu-btn" data-sidebar-toggle aria-label="Buka menu">
                        <x-icon name="menu" :size="19" />
                    </button>
                    <div class="page-title">
                        @yield('heading', 'Dashboard')
                        <small>@yield('subheading', $roleLabel.' Panel')</small>
                    </div>
                </div>

                <div class="topbar-actions">
                    <button type="button" class="theme-btn" data-theme-toggle aria-label="Ganti tema">
                        <x-icon name="sun" :size="18" class="ic-sun" />
                        <x-icon name="moon" :size="18" class="ic-moon" />
                    </button>

                    <div class="user-menu">
                        <button type="button" class="user-chip" data-user-menu aria-label="Menu pengguna">
                            <span class="avatar">{{ $user->initials }}</span>
                            <span class="name">{{ $user->name }}<span class="role" style="display:block">{{ $roleLabel }}</span></span>
                            <x-icon name="chevron-down" :size="15" />
                        </button>
                        <div class="user-menu-panel">
                            @if ($role === 'member')
                                <a href="{{ route('member.profile.edit') }}"><x-icon name="user" :size="16" /> Profil saya</a>
                            @endif
                            <a href="{{ route('home') }}"><x-icon name="home" :size="16" /> Halaman utama</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"><x-icon name="logout" :size="16" /> Keluar</button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main class="app-content">
                @include('partials.flash')
                @yield('content')
            </main>
        </div>
    </div>

    <script src="{{ asset('js/app.js') }}?v=1.2"></script>
    @stack('scripts')
</body>
</html>
