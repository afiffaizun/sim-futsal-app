@extends('layouts.app')

@section('title', 'Atur Jam Operasional')
@section('heading', 'Atur Jam Operasional')
@section('subheading', 'Jam buka & nama venue')

@section('content')
    <div class="page-head">
        <div>
            <h1>Atur Jam Operasional</h1>
            <p>Atur jam buka dan tutup venue serta nama venue. Slot 1 jam mengikuti rentang ini.</p>
        </div>
    </div>

    <div class="layout-split">
        <div class="stack">
            <div class="card">
                <div class="card-head"><h3 style="margin:0">Jam operasional &amp; venue</h3></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('owner.hours.update') }}">
                        @csrf
                        <div class="field">
                            <label for="brand">Nama venue</label>
                            <input type="text" id="brand" name="brand" value="{{ old('brand', $brand) }}" required>
                        </div>
                        <div class="form-grid">
                            <div class="field">
                                <label for="open_hour">Jam buka</label>
                                <select id="open_hour" name="open_hour" required>
                                    @for ($h = 0; $h <= 22; $h++)
                                        <option value="{{ $h }}" @selected((int) old('open_hour', $openHour) === $h)>{{ jam_id($h) }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="field">
                                <label for="close_hour">Jam tutup</label>
                                <select id="close_hour" name="close_hour" required>
                                    @for ($h = 1; $h <= 23; $h++)
                                        <option value="{{ $h }}" @selected((int) old('close_hour', $closeHour) === $h)>{{ jam_id($h) }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary mt-3">Simpan jam operasional</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="card card-pad">
            <span class="badge badge-brand mb-1">Pratinjau</span>
            <h3 style="margin-bottom:6px">{{ sprintf('%02d.00', $openHour) }} – {{ sprintf('%02d.00', $closeHour) }}</h3>
            <p class="small text-muted">{{ $closeHour - $openHour }} slot per lapangan per hari.</p>
            <div class="grid grid-2" style="gap:10px">
                <div style="padding:12px;border:1px solid var(--border);border-radius:10px">
                    <div class="small text-muted">Slot siang</div>
                    <div class="strong">{{ $openHour }}.00 – 17.00</div>
                </div>
                <div style="padding:12px;border:1px solid var(--border);border-radius:10px">
                    <div class="small text-muted">Slot malam</div>
                    <div class="strong">17.00 – {{ sprintf('%02d.00', $closeHour) }}</div>
                </div>
            </div>
            <p class="small text-muted mt-3" style="margin-bottom:0">Harga siang/malam diatur melalui menu Atur Tarif.</p>
        </div>
    </div>
@endsection
