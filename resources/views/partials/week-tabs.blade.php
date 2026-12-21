@php
    $weekAnchor = $weekAnchor ?? '';
    $weekParams = $weekParams ?? [];

    $weekUrl = function ($targetField, $offset) use ($weekRoute, $weekParams, $weekAnchor) {
        return route($weekRoute, array_merge($weekParams, [
            'field_id' => $targetField->id,
            'week' => $offset,
        ])).$weekAnchor;
    };
@endphp

<div class="card card-pad mb-3">
    <div class="label">Pilih lapangan</div>
    <div class="tabs center mt-1">
        @foreach ($fields as $f)
            <a href="{{ $weekUrl($f, $weekOffset) }}" class="tab {{ $field->id === $f->id ? 'active' : '' }}">{{ $f->name }}</a>
        @endforeach
    </div>
</div>
