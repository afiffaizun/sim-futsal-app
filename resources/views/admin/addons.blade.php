@extends('layouts.app')

@section('title', 'Layanan Tambahan')
@section('heading', 'Layanan Tambahan')
@section('subheading', 'Kelola add-on dan harga')

@section('content')
    <div class="page-head">
        <div>
            <h1>Layanan tambahan</h1>
            <p>Layanan yang bisa ditambahkan member saat memesan.</p>
        </div>
    </div>

    <div class="layout-split">
        <div class="card">
            <div class="card-head"><h3 style="margin:0">Daftar layanan</h3><span class="badge">{{ $addons->count() }}</span></div>
            <div class="card-body">
                @forelse ($addons as $addon)
                    <div style="border:1px solid var(--border);border-radius:11px;padding:13px;margin-bottom:10px">
                        <div class="row-between mb-1">
                            <strong>{{ $addon->name }}</strong>
                            <span class="badge {{ $addon->is_active ? 'badge-success' : 'badge-muted' }}">{{ $addon->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                        </div>
                        <form method="POST" action="{{ route('admin.addons.update', $addon) }}" class="row wrap">
                            @csrf
                            <input type="text" name="name" value="{{ $addon->name }}" required style="max-width:220px">
                            <input type="number" name="price" value="{{ $addon->price }}" min="0" required style="max-width:150px">
                            <button type="submit" class="btn btn-soft btn-sm">Simpan</button>
                        </form>
                        <div class="row mt-1" style="gap:8px">
                            <form method="POST" action="{{ route('admin.addons.toggle', $addon) }}">
                                @csrf
                                <button type="submit" class="btn btn-ghost btn-sm">{{ $addon->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                            </form>
                            <form method="POST" action="{{ route('admin.addons.destroy', $addon) }}" data-confirm="Hapus layanan {{ $addon->name }}?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--danger, #e53e3e)">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="small text-muted">Belum ada layanan.</p>
                @endforelse
            </div>
        </div>

        <div class="card card-pad">
            <h3 style="margin-bottom:4px">Tambah layanan</h3>
            <p class="small text-muted">Layanan baru langsung tersedia saat memesan.</p>
            <form method="POST" action="{{ route('admin.addons.store') }}">
                @csrf
                <div class="field">
                    <label for="name">Nama layanan</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Mis. Sewa rompi" required>
                </div>
                <div class="field">
                    <label for="price">Harga (Rp)</label>
                    <input type="number" id="price" name="price" value="{{ old('price') }}" min="0" placeholder="10000" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block"><x-icon name="plus" :size="16" /> Tambah</button>
            </form>
        </div>
    </div>
@endsection
