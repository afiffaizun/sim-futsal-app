@extends('layouts.app')

@section('title', 'Data Member')
@section('heading', 'Data Member')
@section('subheading', 'Kelola akun dan data member terdaftar')

@section('content')
    <div class="page-head">
        <div>
            <h1>Data member</h1>
            <p>{{ $totalMembers }} member terdaftar dalam sistem.</p>
        </div>
        <form method="GET" action="{{ route('admin.members') }}" class="row">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama / email / HP" style="width:220px">
            <button type="submit" class="btn btn-outline btn-sm"><x-icon name="search" :size="15" /> Cari</button>
        </form>
    </div>

    <div class="layout-split">
        <div class="stack" style="gap:15px">
            <div class="card">
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr><th>Member</th><th>Kontak</th><th class="right">Poin</th><th class="right">Pesanan</th><th class="right">Total Belanja</th><th>Aksi</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($members as $member)
                                <tr>
                                    <td>
                                        <div class="row" style="gap:10px">
                                            <span class="avatar">{{ $member->initials }}</span>
                                            <div>
                                                <div class="strong">{{ $member->name }}</div>
                                                <div class="small text-muted">{{ $member->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $member->phone ?: '—' }}</td>
                                    <td class="right mono">{{ number_format($member->points, 0, ',', '.') }}</td>
                                    <td class="right">{{ $member->bookings_count }}</td>
                                    <td class="right mono">{{ rupiah($spend[$member->id] ?? 0) }}</td>
                                    <td>
                                        <div class="row" style="gap:6px">
                                            <button type="button" class="btn btn-soft btn-sm" onclick="document.getElementById('edit-member-{{ $member->id }}').style.display = document.getElementById('edit-member-{{ $member->id }}').style.display === 'none' ? 'table-row' : 'none'">Edit</button>
                                            <form method="POST" action="{{ route('admin.members.destroy', $member) }}" data-confirm="Hapus member {{ $member->name }}?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--danger, #e53e3e)">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <tr id="edit-member-{{ $member->id }}" style="display:none">
                                    <td colspan="6" style="padding:15px;background:var(--card-bg, #f9fafb)">
                                        <form method="POST" action="{{ route('admin.members.update', $member) }}">
                                            @csrf
                                            <div class="form-grid mb-2">
                                                <div class="field" style="margin:0">
                                                    <label>Nama</label>
                                                    <input type="text" name="name" value="{{ $member->name }}" required>
                                                </div>
                                                <div class="field" style="margin:0">
                                                    <label>Email</label>
                                                    <input type="email" name="email" value="{{ $member->email }}" required>
                                                </div>
                                            </div>
                                            <div class="form-grid mb-2">
                                                <div class="field" style="margin:0">
                                                    <label>No. HP</label>
                                                    <input type="text" name="phone" value="{{ $member->phone }}">
                                                </div>
                                                <div class="field" style="margin:0">
                                                    <label>Password Baru (opsional)</label>
                                                    <input type="password" name="password" placeholder="Kosongkan jika tidak diubah">
                                                </div>
                                            </div>
                                            <div class="row">
                                                <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
                                                <button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('edit-member-{{ $member->id }}').style.display = 'none'">Batal</button>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6"><div class="empty" style="padding:32px"><p style="margin:0">Tidak ada member ditemukan.</p></div></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="pagination">{{ $members->links() }}</div>
        </div>

        <div class="card card-pad">
            <h3 style="margin-bottom:4px">Tambah member</h3>
            <p class="small text-muted">Daftarkan akun member baru secara manual.</p>
            <form method="POST" action="{{ route('admin.members.store') }}">
                @csrf
                <div class="field">
                    <label for="name">Nama lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Nama member" required>
                </div>
                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="email@domain.com" required>
                </div>
                <div class="field">
                    <label for="phone">No. HP / WhatsApp</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" placeholder="08123456789">
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Minimal 6 karakter" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block"><x-icon name="plus" :size="16" /> Tambah member</button>
            </form>
        </div>
    </div>
@endsection
