@extends('layouts.app')

@section('title', 'Pengumuman')
@section('heading', 'Pengumuman')
@section('subheading', 'Tampilkan info penting di beranda')

@section('content')
    <div class="page-head">
        <div>
            <h1>Pengumuman</h1>
            <p>Pengumuman aktif akan muncul di halaman depan.</p>
        </div>
    </div>

    <div class="layout-split">
        <div class="card">
            <div class="card-head"><h3 style="margin:0">Daftar pengumuman</h3><span class="badge">{{ $announcements->count() }}</span></div>
            <div class="card-body">
                @forelse ($announcements as $announcement)
                    <div class="announcement mb-2" style="{{ $announcement->is_active ? '' : 'opacity:.6' }}">
                        <span class="ic"><x-icon name="megaphone" :size="18" /></span>
                        <div class="grow">
                            <div class="row-between">
                                <strong>{{ $announcement->title }}</strong>
                                <span class="badge {{ $announcement->is_active ? 'badge-success' : 'badge-muted' }}">{{ $announcement->is_active ? 'Tampil' : 'Disembunyikan' }}</span>
                            </div>
                            <p class="small" style="margin:4px 0 8px">{{ $announcement->body }}</p>
                            <div class="row">
                                <form method="POST" action="{{ route('admin.announcements.toggle', $announcement) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-ghost btn-sm">{{ $announcement->is_active ? 'Sembunyikan' : 'Tampilkan' }}</button>
                                </form>
                                <form method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}" data-confirm="Hapus pengumuman ini?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--danger)">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="small text-muted">Belum ada pengumuman.</p>
                @endforelse
            </div>
        </div>

        <div class="card card-pad">
            <h3 style="margin-bottom:4px">Tambah pengumuman</h3>
            <p class="small text-muted">Langsung tampil jika disimpan sebagai aktif.</p>
            <form method="POST" action="{{ route('admin.announcements.store') }}">
                @csrf
                <div class="field">
                    <label for="title">Judul</label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" placeholder="Mis. Promo hari kerja" required>
                </div>
                <div class="field">
                    <label for="body">Isi</label>
                    <textarea id="body" name="body" required placeholder="Tulis pengumuman...">{{ old('body') }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-block"><x-icon name="plus" :size="16" /> Tambah</button>
            </form>
        </div>
    </div>
@endsection
