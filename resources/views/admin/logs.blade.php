@extends('layouts.app')

@section('title', 'Log Aktivitas')
@section('heading', 'Log Aktivitas')
@section('subheading', 'Jejak tindakan penting')

@section('content')
    <div class="page-head">
        <div>
            <h1>Log aktivitas</h1>
            <p>Setiap tindakan penting tercatat di sini.</p>
        </div>
        <form method="GET" action="{{ route('admin.logs') }}" class="row">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari aksi / keterangan" style="width:220px">
            <button type="submit" class="btn btn-outline btn-sm"><x-icon name="search" :size="15" /> Cari</button>
        </form>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>Waktu</th><th>Pelaku</th><th>Aksi</th><th>Keterangan</th></tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td class="nowrap small text-muted">{{ $log->created_at->translatedFormat('d M Y, H:i') }}</td>
                            <td>
                                <div class="row" style="gap:8px">
                                    <span class="avatar" style="width:30px;height:30px;font-size:.66rem">{{ $log->user?->initials ?? 'SY' }}</span>
                                    <span>{{ $log->user?->name ?? 'Sistem' }}</span>
                                </div>
                            </td>
                            <td><span class="badge badge-muted">{{ $log->action }}</span></td>
                            <td>{{ $log->description }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4"><div class="empty" style="padding:32px"><p style="margin:0">Belum ada log.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="pagination">{{ $logs->links() }}</div>
@endsection
