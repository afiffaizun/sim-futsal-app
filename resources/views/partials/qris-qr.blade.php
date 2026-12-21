@php
    $n = 21;
    $cells = [];
    mt_srand(7);
    for ($y = 0; $y < $n; $y++) {
        for ($x = 0; $x < $n; $x++) {
            $cells[$y][$x] = mt_rand(0, 100) > 52;
        }
    }
    $finder = function ($ox, $oy) use (&$cells) {
        for ($y = 0; $y < 7; $y++) {
            for ($x = 0; $x < 7; $x++) {
                $edge = ($x === 0 || $x === 6 || $y === 0 || $y === 6);
                $core = ($x >= 2 && $x <= 4 && $y >= 2 && $y <= 4);
                $cells[$oy + $y][$ox + $x] = $edge || $core;
            }
        }
    };
    $finder(0, 0);
    $finder($n - 7, 0);
    $finder(0, $n - 7);
@endphp
<svg class="qr-grid" viewBox="0 0 {{ $n }} {{ $n }}" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Kode QRIS">
    <rect width="{{ $n }}" height="{{ $n }}" fill="#ffffff"/>
    @for ($y = 0; $y < $n; $y++)
        @for ($x = 0; $x < $n; $x++)
            @if ($cells[$y][$x])
                <rect x="{{ $x }}" y="{{ $y }}" width="1" height="1" fill="#0a2b1c"/>
            @endif
        @endfor
    @endfor
</svg>
