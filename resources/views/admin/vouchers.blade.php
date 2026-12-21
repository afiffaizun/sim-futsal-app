@extends('layouts.app')

@section('title', 'Data Voucher')
@section('heading', 'Data Voucher')
@section('subheading', 'Kelola kode potongan dan penambahan voucher ke member')

@section('content')
    <div class="page-head">
        <div>
            <h1>Data voucher</h1>
            <p>Voucher dapat dipakai umum atau ditambahkan khusus ke member yang memenuhi syarat (10 jam main / 100 poin).</p>
        </div>
    </div>

    <div class="layout-split">
        <div>
            <div class="card mb-3">
                <div class="card-head"><h3 style="margin:0">Daftar voucher</h3><span class="badge">{{ $vouchers->count() }}</span></div>
                <div class="card-body">
                    @forelse ($vouchers as $voucher)
                        <div style="border:1px solid var(--border);border-radius:11px;padding:13px;margin-bottom:10px">
                            <div class="row-between mb-1">
                                <strong style="letter-spacing:.05em">{{ $voucher->code }}</strong>
                                <span class="badge {{ $voucher->is_active ? 'badge-success' : 'badge-muted' }}">{{ $voucher->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                            </div>
                            <form method="POST" action="{{ route('admin.vouchers.update', $voucher) }}" class="row wrap">
                                @csrf
                                <span class="small text-muted">Potongan (Rp)</span>
                                <input type="number" name="discount" value="{{ $voucher->discount }}" min="0" required style="max-width:160px">
                                <button type="submit" class="btn btn-soft btn-sm">Simpan</button>
                            </form>
                            <div class="row mt-1">
                                <form method="POST" action="{{ route('admin.vouchers.toggle', $voucher) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-ghost btn-sm">{{ $voucher->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                </form>
                                <form method="POST" action="{{ route('admin.vouchers.destroy', $voucher) }}" data-confirm="Hapus voucher {{ $voucher->code }}?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--danger)">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="small text-muted">Belum ada voucher.</p>
                    @endforelse
                </div>
            </div>

            <div class="card">
                <div class="card-head"><h3 style="margin:0">Daftar voucher ke member</h3><span class="badge">{{ $userVouchers->count() }}</span></div>
                <div class="card-body">
                    @forelse ($userVouchers as $uv)
                        <div style="border:1px solid var(--border);border-radius:11px;padding:13px;margin-bottom:10px;{{ $uv->is_used ? 'background:var(--bg-subtle,#f9f9f9);opacity:.7' : '' }}">
                            <div class="row-between mb-1">
                                <strong style="letter-spacing:.05em">{{ $uv->code }}</strong>
                                <span class="badge {{ $uv->is_used ? 'badge-muted' : 'badge-success' }}">{{ $uv->is_used ? 'Sudah digunakan' : 'Aktif' }}</span>
                            </div>
                            <div class="small text-muted mb-1">Member: <strong>{{ $uv->user?->name ?? '—' }}</strong></div>
                            <div class="small text-muted mb-1">Potongan: {{ rupiah($uv->discount) }}</div>
                            @if($uv->is_used && $uv->booking)
                                <div class="small text-muted mb-1">Digunakan pada: {{ $uv->booking->code }}</div>
                            @endif
                            <div class="row mt-1">
                                <form method="POST" action="{{ route('admin.vouchers.assigned.destroy', $uv) }}" data-confirm="Hapus voucher member {{ $uv->code }} untuk {{ $uv->user?->name }}?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--danger)">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="small text-muted">Belum ada voucher yang diberikan ke member.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div>
            <div class="card mb-3">
                <div style="border-bottom: 1px solid var(--border); padding: 18px 22px;">
                    <h3 style="margin: 0;">Tambah voucher</h3>
                </div>
                <div class="card-body">
                    <p class="small text-muted" style="margin-top:0">Kode akan disimpan dalam huruf besar.</p>
                    <form method="POST" action="{{ route('admin.vouchers.store') }}">
                        @csrf
                        <div class="field">
                            <label for="code">Kode voucher</label>
                            <input type="text" id="code" name="code" value="{{ old('code') }}" placeholder="FUTSAL15" required style="text-transform:uppercase">
                        </div>
                        <div class="field">
                            <label for="discount">Potongan (Rp)</label>
                            <input type="number" id="discount" name="discount" value="{{ old('discount') }}" min="0" placeholder="15000" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block"><x-icon name="plus" :size="16" /> Tambah voucher</button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div style="border-bottom: 1px solid var(--border); padding: 18px 22px;">
                    <h3 style="margin: 0;">Tambahkan Voucher ke Member</h3>
                </div>
                <div class="card-body">
                    <p class="small text-muted" style="margin-top:0">Pilih member dan tentukan kode serta nominal voucher kustom untuk diberikan ke akun member.</p>
                    <form method="POST" action="{{ route('admin.vouchers.send') }}">
                        @csrf
                        <div class="field">
                            <label for="user_id">Pilih Member</label>
                            <select id="user_id" name="user_id" required>
                                <option value="">-- Pilih Member --</option>
                                @forelse ($members as $member)
                                    <option value="{{ $member->id }}">{{ $member->name }} (Poin: {{ $member->points }}, Jam: {{ $member->totalHoursPlayed() }} jam)</option>
                                @empty
                                    <option value="" disabled>Belum ada member terdaftar</option>
                                @endforelse
                            </select>
                        </div>
                        <div class="field">
                            <label for="send-code">Kode Voucher</label>
                            <input type="text" id="send-code" name="code" value="GRATIS1" placeholder="Contoh: GRATIS1" required style="text-transform:uppercase">
                        </div>
                        <div class="field">
                            <label for="send-discount">Nominal Potongan (Rp)</label>
                            <input type="number" id="send-discount" name="discount" value="100000" min="0" placeholder="100000" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block" @if($members->isEmpty()) disabled @endif><x-icon name="plus" :size="16" /> Tambahkan Voucher</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
