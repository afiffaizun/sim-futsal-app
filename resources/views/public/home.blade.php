@extends('layouts.public')

@section('title', setting('brand', 'Telaga Futsal 1').' — Booking Lapangan Futsal Online')

@php
    $isWeekend = $date->isWeekend();
    $dayPrice = $tariffs->get(($isWeekend ? 'weekend' : 'weekday').'-day')->price ?? 0;
    $nightPrice = $tariffs->get(($isWeekend ? 'weekend' : 'weekday').'-night')->price ?? 0;
    $openHour = (int) setting('open_hour', 8);
    $closeHour = (int) setting('close_hour', 23);
    $canBook = auth()->check() && auth()->user()->isMember();
    $bookBase = $canBook ? route('member.bookings.create') : route('login');
@endphp

@section('content')
{{-- HERO --}}
<section class="hero" id="home">
    <div class="hero-bg">
        <img src="{{ media_url(setting('homepage_image'), 'images/hero.svg') }}" alt="Suasana lapangan futsal {{ setting('brand', 'Telaga Futsal 1') }}">
    </div>
    <div class="container">
        <div class="hero-inner">
            <div class="hero-copy">
                <span class="hero-tag"><x-icon name="sparkles" :size="15" /> {{ setting('hero_highlight', '#MainSemakinMudah') }}</span>
                <h1>{{ setting('hero_title', 'Sekarang Giliranmu') }}</h1>
                <p>{{ setting('hero_description') }}</p>
                <div class="hero-chips">
                    <span class="chip" style="background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.16);color:#eafff4"><x-icon name="pin" :size="14" /> {{ setting('address') }}</span>
                    @foreach ($fields as $chipField)
                        <a href="#lapangan"><span class="dot"></span> {{ $chipField->name }}</a>
                    @endforeach
                </div>
            </div>

            <div class="booking-card">
                <h3>Cek jadwal &amp; pesan</h3>
                <p class="hint">Pilih tanggal dan lapangan untuk melihat jam kosong.</p>
                <form method="GET" action="{{ route('home') }}#jadwal">
                    <div class="field">
                        <label for="hero-date">Tanggal bermain</label>
                        <input type="date" id="hero-date" name="date" value="{{ $date->toDateString() }}" min="{{ today()->toDateString() }}" max="{{ today()->addDays(60)->toDateString() }}">
                    </div>
                    <div class="form-grid">
                        <div class="field">
                            <label for="hero-field">Lapangan</label>
                            <select id="hero-field" name="field_id">
                                @foreach ($fields as $f)
                                    <option value="{{ $f->id }}" @selected($field->id === $f->id)>{{ $f->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label for="hero-duration">Durasi</label>
                            <select id="hero-duration" name="duration">
                                <option value="1">1 jam</option>
                                <option value="2">2 jam</option>
                                <option value="3">3 jam</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block btn-lg">
                        Cek ketersediaan <x-icon name="arrow-right" :size="17" />
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

{{-- SUMMARY --}}
<div class="container">
    <div class="summary-strip">
        <div class="summary-item">
            <div class="value">{{ $fields->count() }} lapangan</div>
            <div class="label">Lapangan futsal</div>
        </div>
        <div class="summary-item">
            <div class="value">{{ sprintf('%02d.00', $openHour) }}–{{ sprintf('%02d.00', $closeHour) }}</div>
            <div class="label">Buka setiap hari</div>
        </div>
        <div class="summary-item">
            <div class="value">{{ $ratingCount > 0 ? number_format($ratingAvg, 1) : '—' }} <span style="font-size:.8rem;color:var(--muted);font-weight:600">/ 5</span></div>
            <div class="label">{{ $ratingCount }} ulasan pemain</div>
        </div>
        <div class="summary-item">
            <div class="value">{{ number_format($memberCount, 0, ',', '.') }}+</div>
            <div class="label">Member terdaftar</div>
        </div>
    </div>
</div>

{{-- ANNOUNCEMENTS --}}
@if ($announcements->isNotEmpty())
    <section class="section-sm">
        <div class="container stack-sm">
            @foreach ($announcements as $announcement)
                <div class="announcement">
                    <span class="ic"><x-icon name="megaphone" :size="19" /></span>
                    <div>
                        <strong>{{ $announcement->title }}</strong>
                        <p style="margin:2px 0 0">{{ $announcement->body }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endif

{{-- HOW TO BOOK --}}
<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Cara memesan</span>
            <h2>Empat langkah, langsung main</h2>
            <p>Tanpa antre dan tanpa telepon. Semua jadwal transparan dan selalu terbarui.</p>
        </div>
        <div class="steps">
            <div class="step">
                <div class="num">1</div>
                <h4>Daftar / masuk</h4>
                <p>Buat akun member untuk mulai memesan dan mengumpulkan poin.</p>
            </div>
            <div class="step">
                <div class="num">2</div>
                <h4>Pilih jadwal</h4>
                <p>Pilih lapangan, tanggal, dan jam yang masih tersedia.</p>
            </div>
            <div class="step">
                <div class="num">3</div>
                <h4>Bayar</h4>
                        <p>Bayar online lewat QRIS atau tunai di kasir. Bukti pemesanan langsung diterbitkan saat booking dikonfirmasi.</p>
            </div>
            <div class="step">
                <div class="num">4</div>
                <h4>Main</h4>
                <p>Tunjukkan kuitansi saat datang, lalu turun ke lapangan.</p>
            </div>
        </div>
    </div>
</section>

{{-- SCHEDULE --}}
<section class="section" id="jadwal" style="scroll-margin-top:90px;background:var(--bg-soft)">
    <div class="container">
        <div class="schedule-bar">
            <div class="section-head" style="margin-bottom:0">
                <span class="eyebrow">Jadwal lapangan</span>
                <h2>Jam kosong minggu ini</h2>
                <p style="margin:0">Pilih lapangan dan minggu untuk melihat ketersediaan jam.</p>
            </div>
        </div>

        @php
            $weekInclude = [
                'fields' => $fields,
                'field' => $field,
                'days' => $days,
                'weekSlots' => $weekSlots,
                'weekStart' => $weekStart,
                'weekOffset' => $weekOffset,
                'maxWeek' => $maxWeek,
                'weekRoute' => 'home',
                'weekAnchor' => '#jadwal',
                'mode' => 'link',
            ];
        @endphp
        @include('partials.week-tabs', $weekInclude)
        @include('partials.week-schedule', $weekInclude)
    </div>
</section>

{{-- FIELDS & TARIFFS --}}
<section class="section" id="lapangan" style="scroll-margin-top:90px">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Lapangan &amp; tarif</span>
            <h2>Empat lapangan, satu standar terbaik</h2>
            <p>Harga per jam, berbeda untuk hari kerja dan akhir pekan.</p>
        </div>

        <div class="grid grid-4">
            @foreach ($fields as $field)
                @php
                    $slots = $fieldSlots[$field->id] ?? [];
                    $free = collect($slots)->where('status', 'available')->take(4);
                    $lowest = min($dayPrice, $nightPrice);
                @endphp
                <article class="card field-card card-hover">
                    <div class="field-media">
                        <img src="{{ $field->imageUrl() }}" alt="Foto {{ $field->name }}">
                        <span class="code">{{ $field->code }}</span>
                    </div>
                    <div class="field-body">
                        <div>
                            <h3 style="margin-bottom:2px">{{ $field->name }}</h3>
                        </div>
                        <div class="price-box">
                            <span class="amount">{{ rupiah($lowest) }}</span>
                            <span class="unit">/ jam</span>
                        </div>
                        <div class="small text-muted">Siang {{ rupiah($dayPrice) }} · Malam {{ rupiah($nightPrice) }}</div>
                        <div class="field-chips">
                            @forelse ($free as $slot)
                                <span class="field-chip free">{{ $slot['label'] }}</span>
                            @empty
                                <span class="field-chip full">Penuh di tanggal ini</span>
                            @endforelse
                        </div>
                        <a href="{{ $bookBase }}{{ $canBook ? '?field_id='.$field->id.'&date='.$date->toDateString() : '' }}" class="btn btn-primary btn-block mt-1">
                            Booking sekarang <x-icon name="arrow-right" :size="16" />
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="card mt-3" style="overflow:hidden">
            <div class="card-head">
                <h3 style="margin:0">Tarif sewa per jam</h3>
                <span class="badge badge-brand">Berlaku semua lapangan</span>
            </div>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Hari</th>
                            <th>Siang (sebelum 17.00)</th>
                            <th>Malam (mulai 17.00)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Hari kerja (Senin–Jumat)</td>
                            <td class="mono">{{ rupiah($tariffs->get('weekday-day')->price ?? 0) }}</td>
                            <td class="mono">{{ rupiah($tariffs->get('weekday-night')->price ?? 0) }}</td>
                        </tr>
                        <tr>
                            <td>Akhir pekan (Sabtu–Minggu)</td>
                            <td class="mono">{{ rupiah($tariffs->get('weekend-day')->price ?? 0) }}</td>
                            <td class="mono">{{ rupiah($tariffs->get('weekend-night')->price ?? 0) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

{{-- FACILITIES --}}
<section class="section" id="fasilitas" style="scroll-margin-top:90px;background:var(--bg-soft)">
    <div class="container">
        <div class="section-head center">
            <span class="eyebrow" style="justify-content:center">Fasilitas</span>
            <h2>Semua yang kamu butuhkan</h2>
            <p>Datang tanpa repot, pulang dengan puas.</p>
        </div>
        <div class="grid grid-3">
            <div class="feature">
                <span class="ic"><x-icon name="pin" :size="21" /></span>
                <div><h4>Parkir luas</h4><p>Area parkir aman untuk motor dan mobil.</p></div>
            </div>
            <div class="feature">
                <span class="ic"><x-icon name="users" :size="21" /></span>
                <div><h4>Kantin</h4><p>Makanan dan minuman ringan tersedia di lokasi.</p></div>
            </div>
            <div class="feature">
                <span class="ic"><x-icon name="ball" :size="21" /></span>
                <div><h4>Sewa perlengkapan</h4><p>Rompi, bola, dan air mineral bisa ditambahkan.</p></div>
            </div>
            <div class="feature">
                <span class="ic"><x-icon name="shield" :size="21" /></span>
                <div><h4>Ruang ganti</h4><p>Ruang ganti dan toilet bersih untuk semua pemain.</p></div>
            </div>
            <div class="feature">
                <span class="ic"><x-icon name="moon" :size="21" /></span>
                <div><h4>Mushola</h4><p>Masjid kecil untuk sholat pemain.</p></div>
            </div>
            <div class="feature">
                <span class="ic"><x-icon name="user" :size="21" /></span>
                <div><h4>Kamar mandi</h4><p>Kamar mandi bersih untuk semua pemain.</p></div>
            </div>
        </div>
    </div>
</section>

{{-- REVIEWS --}}
<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Kata pemain</span>
            <h2>Mereka sudah turun ke lapangan</h2>
            <p>{{ $ratingCount }} ulasan dengan rata-rata {{ $ratingCount > 0 ? number_format($ratingAvg, 1) : '—' }} dari 5.</p>
        </div>
        <div class="grid grid-3">
            @forelse ($reviews as $review)
                <div class="review-card">
                    <x-stars :rating="$review->rating" />
                    <p style="margin:0;color:var(--text-soft)">“{{ $review->comment }}”</p>
                    <div class="review-user">
                        <span class="avatar">{{ $review->user->initials }}</span>
                        <div>
                            <div class="name">{{ $review->user->name }}</div>
                            <div class="meta">{{ $review->created_at->translatedFormat('d M Y') }}</div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="empty" style="grid-column:1/-1">
                    <span class="ic"><x-icon name="star" :size="24" /></span>
                    <h3>Belum ada ulasan</h3>
                    <p>Jadilah yang pertama memberi ulasan setelah bermain.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- FAQ --}}
<section class="section" id="faq" style="scroll-margin-top:90px;background:var(--bg-soft)">
    <div class="container">
        <div class="grid" style="grid-template-columns:.8fr 1.2fr;gap:40px;align-items:start">
            <div class="section-head" style="margin-bottom:0">
                <span class="eyebrow">Pertanyaan umum</span>
                <h2>Masih ada yang ingin ditanyakan?</h2>
                <p>Hubungi kami di <strong>{{ setting('phone') }}</strong> atau <strong>{{ setting('email') }}</strong>.</p>
            </div>
            <div>
                @forelse ($faqs as $faq)
                    <details class="faq-item">
                        <summary>
                            {{ $faq->question }}
                            <span class="plus"><x-icon name="plus" :size="18" /></span>
                        </summary>
                        <div class="answer">{{ $faq->answer }}</div>
                    </details>
                @empty
                    <p class="text-muted">Belum ada FAQ.</p>
                @endforelse
            </div>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="section-sm">
    <div class="container">
        <div class="card" style="background:linear-gradient(120deg,var(--green-800),var(--green-950));border:0;color:#eafff4;overflow:hidden">
            <div class="card-body" style="display:flex;align-items:center;justify-content:space-between;gap:24px;flex-wrap:wrap;padding:clamp(24px,4vw,44px)">
                <div>
                    <span class="hero-tag" style="margin-bottom:10px"><x-icon name="sparkles" :size="15" /> {{ setting('hero_highlight') }}</span>
                    <h2 style="color:#f2fff8;margin-bottom:6px">Siap main? Amankan jamnya sekarang.</h2>
                    <p style="color:rgba(234,255,244,.75);margin:0">Slot favorit cepat penuh, terutama akhir pekan malam.</p>
                </div>
                <div class="row wrap">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-accent btn-lg">Buka dashboard</a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-accent btn-lg">Daftar member</a>
                        <a href="{{ route('login') }}" class="btn btn-outline btn-lg" style="background:transparent;color:#eafff4;border-color:rgba(255,255,255,.35)">Masuk</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
