@props(['rating' => 5, 'size' => 14])
@php $filled = (int) round((float) $rating); @endphp
<span class="stars" aria-label="Rating {{ number_format((float) $rating, 1) }} dari 5">
    @for ($i = 1; $i <= 5; $i++)
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="{{ $i <= $filled ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" aria-hidden="true">
            <path d="m12 3.5 2.6 5.3 5.9.8-4.3 4.2 1 5.9-5.2-2.8-5.2 2.8 1-5.9L3.5 9.6l5.9-.8Z"/>
        </svg>
    @endfor
</span>
