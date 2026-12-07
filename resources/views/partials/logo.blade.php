{{-- Pemanggilan: @include('partials.logo', ['size' => 44]) --}}
{{-- $variant: 'default' (hitam, untuk latar terang) | 'gold' (gradasi emas, untuk latar gelap) --}}
@php
    $size ??= 44;
    $variant ??= 'default';
    $uid ??= 'a';
    $subSize ??= 'text-[9.5px]';
    $titleSize ??= 'text-[19px]';
    $sub ??= 'Lembaga Bimbingan Belajar';
    $subWrap ??= 'max-w-[132px]';
    $stack ??= false;
@endphp
<div class="{{ $stack ? 'flex flex-col items-center gap-3 text-center' : 'flex items-center gap-3' }}">
    <img
        src="{{ asset('images/qualify-logo.png') }}"
        alt="Logo Bimbel QUALIFY"
        width="{{ $size }}"
        height="{{ $size }}"
        class="shrink-0 object-contain"
        style="width: {{ $size }}px; height: {{ $size }}px;"
    >

    <div class="leading-none">
        <div
            class="{{ $titleSize }} font-extrabold tracking-[0.05em]
                @if ($variant === 'gold')
                    bg-gradient-to-b from-[#F9DE8C] via-[#E3AC3C] to-[#A9711A] bg-clip-text text-transparent
                @else
                    text-ink
                @endif"
        >
            QUALIFY
        </div>
        <div
            class="{{ $subSize }} font-semibold uppercase tracking-[0.13em] mt-1.5 {{ $subWrap }}
                @if ($variant === 'gold')
                    text-[#C9B48A]
                @else
                    text-muted
                @endif"
        >
            {{ $sub }}
        </div>
    </div>
</div>
