@extends('layouts.app')

@section('title', 'Data Lapangan')
@section('heading', 'Data Lapangan')
@section('subheading', 'Kelola data dan status lapangan')

@section('content')
    <div class="page-head">
        <div>
            <h1>Data lapangan</h1>
            <p>Kelola daftar lapangan, status aktif, dan informasi lapangan.</p>
        </div>
        <a href="{{ route('admin.content') }}" class="btn btn-outline btn-sm"><x-icon name="image" :size="16" /> Ganti foto</a>
    </div>

    <div class="layout-split">
        <div class="stack" style="gap:15px">
            @foreach ($fields as $field)
                <div class="card" style="overflow:hidden">
                    <div style="position:relative">
                        <img src="{{ $field->imageUrl() }}" alt="{{ $field->name }}" style="width:100%;height:150px;object-fit:cover">
                        <span class="badge {{ $field->is_active ? 'badge-success' : 'badge-danger' }}" style="position:absolute;top:10px;left:10px">{{ $field->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                    </div>
                    <div class="card-body">
                        <div class="row-between mb-2">
                            <div>
                                <h3 style="margin:0">{{ $field->name }}</h3>
                                <div class="small text-muted">{{ $stats[$field->id]['bookings'] }} pesanan · {{ rupiah($stats[$field->id]['revenue']) }} pendapatan</div>
                            </div>
                            <span class="avatar" style="border-radius:10px">{{ $field->code }}</span>
                        </div>
                        <form method="POST" action="{{ route('admin.fields.update', $field) }}">
                            @csrf
                            <div class="field">
                                <label>Nama lapangan</label>
                                <input type="text" name="name" value="{{ $field->name }}" required>
                            </div>
                            <div class="field">
                                <label>Deskripsi</label>
                                <textarea name="description" style="min-height:70px">{{ $field->description }}</textarea>
                            </div>
                            <div class="row">
                                <button type="submit" class="btn btn-soft btn-sm">Simpan</button>
                            </div>
                        </form>
                        <div class="row mt-1" style="gap:8px">
                            <form method="POST" action="{{ route('admin.fields.toggle', $field) }}" data-confirm="{{ $field->is_active ? 'Nonaktifkan' : 'Aktifkan' }} {{ $field->name }}?">
                                @csrf
                                <button type="submit" class="btn btn-ghost btn-sm" style="color:{{ $field->is_active ? 'var(--danger)' : 'var(--success)' }}">
                                    {{ $field->is_active ? 'Nonaktifkan lapangan' : 'Aktifkan lapangan' }}
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.fields.destroy', $field) }}" data-confirm="Hapus lapangan {{ $field->name }}?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--danger, #e53e3e)">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="card card-pad">
            <h3 style="margin-bottom:4px">Tambah lapangan</h3>
            <p class="small text-muted">Tambah lapangan baru ke sistem venue.</p>
            <form method="POST" action="{{ route('admin.fields.store') }}">
                @csrf
                <div class="field">
                    <label for="code">Kode lapangan (mis. C, D)</label>
                    <input type="text" id="code" name="code" value="{{ old('code') }}" maxlength="4" placeholder="Mis. C" required style="text-transform:uppercase">
                </div>
                <div class="field">
                    <label for="name">Nama lapangan</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Mis. Lapangan C" required>
                </div>
                <div class="field">
                    <label for="description">Deskripsi</label>
                    <textarea id="description" name="description" placeholder="Keterangan lapangan..." style="min-height:70px">{{ old('description') }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-block"><x-icon name="plus" :size="16" /> Tambah lapangan</button>
            </form>
        </div>
    </div>
@endsection
