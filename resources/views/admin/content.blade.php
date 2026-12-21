@extends('layouts.app')

@section('title', 'Manajemen Konten')
@section('heading', 'Manajemen Konten')
@section('subheading', 'Halaman depan & gambar')

@section('content')
    @php
        $homeImage = $content['homepage_image'] ?? '';
    @endphp

    <div class="page-head">
        <div>
            <h1>Halaman depan</h1>
            <p>Ubah teks, gambar beranda, dan foto lapangan.</p>
        </div>
        <a href="{{ route('home') }}" target="_blank" class="btn btn-outline btn-sm"><x-icon name="eye" :size="16" /> Lihat halaman depan</a>
    </div>

    <div class="layout-split">
        <div class="stack">
            <div class="card">
                <div class="card-head"><h3 style="margin:0">Teks halaman depan</h3></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.content.text') }}">
                        @csrf
                        <div class="form-grid">
                            <div class="field">
                                <label for="hero_title">Judul hero</label>
                                <input type="text" id="hero_title" name="hero_title" value="{{ old('hero_title', $content['hero_title'] ?? '') }}" required>
                            </div>
                            <div class="field">
                                <label for="hero_highlight">Kata sorot / hashtag</label>
                                <input type="text" id="hero_highlight" name="hero_highlight" value="{{ old('hero_highlight', $content['hero_highlight'] ?? '') }}" required>
                            </div>
                            <div class="field full">
                                <label for="hero_description">Deskripsi</label>
                                <textarea id="hero_description" name="hero_description" required>{{ old('hero_description', $content['hero_description'] ?? '') }}</textarea>
                            </div>
                            <div class="field full">
                                <label for="address">Alamat venue</label>
                                <input type="text" id="address" name="address" value="{{ old('address', $content['address'] ?? '') }}" required>
                            </div>
                            <div class="field">
                                <label for="phone">Telepon</label>
                                <input type="text" id="phone" name="phone" value="{{ old('phone', $content['phone'] ?? '') }}" required>
                            </div>
                            <div class="field">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" value="{{ old('email', $content['email'] ?? '') }}" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan teks</button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-head"><h3 style="margin:0">Gambar halaman depan</h3><span class="badge">{{ $homeImage ? 'Kustom' : 'Bawaan' }}</span></div>
                <div class="card-body">
                    <img src="{{ media_url($homeImage, 'images/hero.svg') }}" alt="Gambar halaman depan" style="width:100%;border-radius:12px;border:1px solid var(--border);margin-bottom:14px;max-height:260px;object-fit:cover">
                    <div class="row wrap">
                        <form method="POST" action="{{ route('admin.content.homepage') }}" enctype="multipart/form-data" class="row wrap">
                            @csrf
                            <input type="file" name="image" accept="image/jpeg,image/png,image/webp" required>
                            <button type="submit" class="btn btn-primary btn-sm">Unggah / ganti</button>
                        </form>
                        @if ($homeImage)
                            <form method="POST" action="{{ route('admin.content.homepage.delete') }}" data-confirm="Kembalikan ke gambar bawaan?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--danger)">Hapus</button>
                            </form>
                        @endif
                    </div>
                    <p class="hint mt-1">Format JPG, PNG, atau WebP. Maks. 8 MB, otomatis diperkecil hingga lebar 1600 px.</p>
                </div>
            </div>
            <div class="card">
                <div class="card-head">
                    <h3 style="margin:0">Logo</h3>
                    <span class="badge badge-brand">Website</span>
                </div>
                <div class="card-body">
                    <img src="{{ media_url($content['logo'] ?? '', 'images/logo-telaga.avif') }}" alt="Logo" style="width:140px;max-width:100%;height:auto;border-radius:12px;border:1px solid var(--border);background:#fff;padding:12px;margin-bottom:14px">
                    <div class="row wrap">
                        <form method="POST" action="{{ route('admin.content.logo') }}" enctype="multipart/form-data" class="row wrap">
                            @csrf
                            <input type="file" name="image" accept="image/jpeg,image/png,image/webp" required>
                            <button class="btn btn-primary btn-sm">Unggah / ganti</button>
                        </form>
                        @if ($content['logo'] ?? '')
                            <form method="POST" action="{{ route('admin.content.logo.delete') }}" data-confirm="Hapus logo?">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-ghost btn-sm" style="color:var(--danger)">Hapus</button>
                            </form>
                        @endif
                    </div>
                    <p class="hint mt-1">Format JPG, PNG, atau WebP. Maks. 8 MB.</p>
                </div>
            </div>
            <div class="card">
                <div class="card-head">
                    <h3 style="margin:0">QRIS Pembayaran</h3>
                    <span class="badge badge-brand">Otomatis</span>
                </div>
                <div class="card-body">
                    @php($qrisImg = $content['qris_image'] ?? '')
                    @if ($qrisImg)
                        <img src="{{ media_url($qrisImg) }}" alt="QRIS" style="width:160px;max-width:100%;height:auto;border-radius:12px;border:1px solid var(--border);background:#fff;padding:12px;margin-bottom:14px">
                    @else
                        <div class="small text-muted mb-2">Belum ada QRIS kustom (menggunakan QRIS default).</div>
                    @endif
                    <div class="row wrap">
                        <form method="POST" action="{{ route('admin.content.qris') }}" enctype="multipart/form-data" class="row wrap">
                            @csrf
                            <input type="file" name="image" accept="image/jpeg,image/png,image/webp" required>
                            <button class="btn btn-primary btn-sm">Unggah / ganti</button>
                        </form>
                        @if ($qrisImg)
                            <form method="POST" action="{{ route('admin.content.qris.delete') }}" data-confirm="Hapus QRIS kustom?">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-ghost btn-sm" style="color:var(--danger)">Hapus</button>
                            </form>
                        @endif
                    </div>
                    <p class="hint mt-1">Format JPG, PNG, atau WebP. Maks. 8 MB.</p>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-head"><h3 style="margin:0">Foto lapangan</h3><span class="badge badge-brand">A–D</span></div>
            <div class="card-body">
                <div class="stack">
                    @foreach ($fields as $field)
                        <div style="border:1px solid var(--border);border-radius:12px;overflow:hidden">
                            <img src="{{ $field->imageUrl() }}" alt="{{ $field->name }}" style="width:100%;height:120px;object-fit:cover">
                            <div class="card-pad" style="padding:12px">
                                <div class="row-between mb-1">
                                    <strong style="font-size:.9rem">{{ $field->name }}</strong>
                                    <span class="badge {{ $field->image ? 'badge-success' : 'badge-muted' }}">{{ $field->image ? 'Kustom' : 'Bawaan' }}</span>
                                </div>
                                <form method="POST" action="{{ route('admin.content.field', $field) }}" enctype="multipart/form-data" class="stack-sm">
                                    @csrf
                                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp" required style="font-size:.78rem">
                                    <div class="row">
                                        <button type="submit" class="btn btn-soft btn-sm">Unggah</button>
                                    </div>
                                </form>
                                @if ($field->image)
                                    <form method="POST" action="{{ route('admin.content.field.delete', $field) }}" data-confirm="Hapus foto {{ $field->name }}?" class="mt-1">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--danger)">Hapus foto</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
