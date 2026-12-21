@extends('layouts.public')

@section('title', 'Ulasan')

@section('content')
    <div class="container" style="padding: 16px 0 48px">
    <div class="page-head">
        <div>
            <h1>Ulasan</h1>
            <p>Beri rating untuk pesanan yang sudah lunas.</p>
        </div>
    </div>

    <div class="layout-split">
        <div class="stack">
            <div class="card">
                <div class="card-head"><h3 style="margin:0">Menunggu ulasan</h3><span class="badge badge-warning">{{ $eligible->count() }}</span></div>
                <div class="card-body">
                    @forelse ($eligible as $booking)
                        <div class="card mb-2" style="box-shadow:none">
                            <div class="card-body">
                                <div class="row-between mb-2">
                                    <div class="row">
                                        <span class="avatar" style="border-radius:10px">{{ $booking->field->code }}</span>
                                        <div>
                                            <div class="strong">{{ $booking->field->name }}</div>
                                            <div class="small text-muted">{{ tanggal_id($booking->booking_date) }} · {{ $booking->timeRange() }} · {{ $booking->code }}</div>
                                        </div>
                                    </div>
                                </div>
                                <form method="POST" action="{{ route('member.reviews.store') }}">
                                    @csrf
                                    <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                                    <div class="form-grid">
                                        <div class="field">
                                            <label for="rating-{{ $booking->id }}">Rating</label>
                                            <select id="rating-{{ $booking->id }}" name="rating" required>
                                                <option value="5">★★★★★ · Sangat puas</option>
                                                <option value="4">★★★★ · Puas</option>
                                                <option value="3">★★★ · Cukup</option>
                                                <option value="2">★★ · Kurang</option>
                                                <option value="1">★ · Kecewa</option>
                                            </select>
                                        </div>
                                        <div class="field">
                                            <label for="comment-{{ $booking->id }}">Komentar (opsional)</label>
                                            <input type="text" id="comment-{{ $booking->id }}" name="comment" placeholder="Ceritakan pengalamanmu">
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-sm">Kirim ulasan</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="empty">
                            <span class="ic"><x-icon name="check" :size="24" /></span>
                            <h3>Tidak ada yang menunggu</h3>
                            <p>Semua pesanan lunas sudah kamu ulas. Terima kasih!</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-head"><h3 style="margin:0">Ulasan saya</h3></div>
            <div class="card-body">
                @forelse ($myReviews as $review)
                    <div class="mb-3" style="padding-bottom:16px;border-bottom:1px solid var(--border)">
                        <div class="row-between">
                            <x-stars :rating="$review->rating" />
                            <span class="small text-muted">{{ $review->created_at->translatedFormat('d M Y') }}</span>
                        </div>
                        <p style="margin:8px 0 4px">{{ $review->comment ?: '—' }}</p>
                        <div class="small text-muted">{{ $review->booking?->code }} · {{ $review->booking?->field?->name }}</div>
                    </div>
                @empty
                    <p class="text-muted small">Belum ada ulasan.</p>
                @endforelse
            </div>
        </div>
    </div>
    </div>
@endsection
