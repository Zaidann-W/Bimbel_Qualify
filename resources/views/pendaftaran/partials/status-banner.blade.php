@php
    $isDitolak = $application->status === 'ditolak';
    $isPerbaikan = $application->status === 'perlu_perbaikan';
    $showBanner = $isDitolak || $isPerbaikan;
@endphp

<div id="status-banner"
     class="mt-8 max-w-[800px] mx-auto {{ $showBanner ? '' : 'hidden' }}">
    <div class="rounded-xl border p-4 mb-6
        @if($isDitolak) bg-ember-50 border-ember-100 text-ember-700 @else bg-gold/10 border-gold/30 text-bronze @endif">
        <div class="flex items-start gap-3">
            <span class="shrink-0 mt-0.5">
                @if($isDitolak)
                    @include('partials.icon', ['name' => 'x-circle', 'class' => 'h-5 w-5 text-ember-600'])
                @else
                    @include('partials.icon', ['name' => 'alert-circle', 'class' => 'h-5 w-5 text-bronze'])
                @endif
            </span>
            <div class="min-w-0">
                <p class="font-semibold text-ink mb-1">
                    @if($isDitolak) Pendaftaran Ditolak @else Perlu Perbaikan Berkas @endif
                </p>
                <p id="status-reason" class="text-[13px] leading-[1.6]">
                    {{ $application->status_reason ?? 'Tidak ada catatan tambahan dari admin.' }}
                </p>
            </div>
        </div>
    </div>
</div>
