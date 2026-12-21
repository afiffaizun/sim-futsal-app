@extends('layouts.app')

@section('title', 'Atur Tarif')
@section('heading', 'Atur Tarif')
@section('subheading', 'Harga sewa per jam')

@section('content')
    <div class="page-head">
        <div>
            <h1>Atur tarif</h1>
            <p>Tarif berlaku untuk semua lapangan. Perubahan langsung dipakai saat memesan.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('owner.tariffs.update') }}">
        @csrf
        <div class="grid grid-2">
            @php
                $groups = [
                    ['weekday', 'Hari kerja', 'Senin – Jumat'],
                    ['weekend', 'Akhir pekan', 'Sabtu – Minggu'],
                ];
                $times = ['day' => ['Siang', 'Sebelum 17.00'], 'night' => ['Malam', 'Mulai 17.00']];
            @endphp

            @foreach ($groups as [$dayKey, $dayLabel, $daySub])
                <div class="card">
                    <div class="card-head">
                        <div>
                            <h3 style="margin:0">{{ $dayLabel }}</h3>
                            <div class="small text-muted">{{ $daySub }}</div>
                        </div>
                        <span class="badge badge-brand">{{ strtoupper($dayKey) }}</span>
                    </div>
                    <div class="card-body">
                        @foreach ($times as $timeKey => [$timeLabel, $timeSub])
                            @php $tariff = $tariffs->get($dayKey.'_'.$timeKey); @endphp
                            <div class="field">
                                <label for="price-{{ $dayKey }}-{{ $timeKey }}">{{ $timeLabel }} · {{ $timeSub }}</label>
                                <input type="number" id="price-{{ $dayKey }}-{{ $timeKey }}" name="prices[{{ $tariff?->id }}]" value="{{ $tariff?->price }}" min="0" required>
                                <span class="hint">Saat ini: {{ rupiah($tariff?->price ?? 0) }} / jam</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <div class="card card-pad mt-3">
            <div class="row-between">
                <div>
                    <strong>Simpan perubahan tarif</strong>
                    <div class="small text-muted">Perubahan tarif akan tercatat di log aktivitas.</div>
                </div>
                <button type="submit" class="btn btn-primary">Simpan tarif</button>
            </div>
        </div>
    </form>
@endsection
