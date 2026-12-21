@extends('layouts.app')

@section('title', 'Atur Kebijakan Pemesanan')
@section('heading', 'Atur Kebijakan Pemesanan')
@section('subheading', 'Batas waktu pembatalan & ubah jadwal')

@section('content')
    <div class="page-head">
        <div>
            <h1>Atur Kebijakan Pemesanan</h1>
            <p>Atur ketentuan batas waktu member dapat membatalkan atau mengubah jadwal pesanan.</p>
        </div>
    </div>

    <div class="card" style="max-width:700px">
        <div class="card-head"><h3 style="margin:0">Kebijakan pembatalan &amp; reschedule</h3></div>
        <div class="card-body">
            <form method="POST" action="{{ route('owner.policy.update') }}">
                @csrf
                <div class="field">
                    <label for="cancel_hours">Batas pembatalan (jam sebelum main)</label>
                    <input type="number" id="cancel_hours" name="cancel_hours" value="{{ old('cancel_hours', $cancelHours) }}" min="0" max="168" required>
                    <small class="text-muted" style="display:block;margin-top:4px">Contoh: 24 berarti pembatalan paling lambat 24 jam sebelum jadwal bermain.</small>
                </div>
                <div class="field">
                    <label for="reschedule_hours">Batas ubah jadwal (jam sebelum main)</label>
                    <input type="number" id="reschedule_hours" name="reschedule_hours" value="{{ old('reschedule_hours', $rescheduleHours) }}" min="0" max="168" required>
                    <small class="text-muted" style="display:block;margin-top:4px">Contoh: 24 berarti ubah jadwal paling lambat 24 jam sebelum jadwal bermain.</small>
                </div>

                <button type="submit" class="btn btn-primary mt-3">Simpan kebijakan pemesanan</button>
            </form>
        </div>
    </div>
@endsection
