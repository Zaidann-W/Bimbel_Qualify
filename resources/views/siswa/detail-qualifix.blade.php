@extends('layouts.siswa')

@section('title', 'Detail Qualifix - ' . $ticket->title)

@section('content')
@php
    $gayaStatus = [
        'menunggu_tentor' => ['label' => 'Menunggu Jawaban', 'kelas' => 'bg-sand text-muted ring-1 ring-line'],
        'sedang_dibahas' => ['label' => 'Sudah Dijawab', 'kelas' => 'bg-sandgold text-bronze'],
        'selesai' => ['label' => 'Selesai / Dipahami', 'kelas' => 'bg-emerald-50 text-emerald-700'],
    ];
    $statusSekarang = $gayaStatus[$ticket->status] ?? [
        'label' => ucfirst(str_replace('_', ' ', $ticket->status)),
        'kelas' => 'bg-sand text-muted ring-1 ring-line',
    ];

    $lampiranSoal = $ticket->attachments
        ->where('answer_id', null)
        ->filter(fn ($lampiran) => $lampiran->file !== null)
        ->values();

    $jawabanTentor = $ticket->answers->last();
    $tentorJawab = $jawabanTentor?->staff ?? $ticket->staff->first();

    // Sapaan dan gelar dipisah dari nama: "Kak Hendra Wijaya, M.Sc" menjadi inisial "HW".
    $namaTentor = $tentorJawab?->full_name_with_title ?? 'Master Tentor';
    $namaPolos = trim((string) preg_replace('/,.*/u', '', $namaTentor));
    $namaPolos = (string) preg_replace('/^(kak|kakak|bu|pak|mr|mrs|ms|miss)\s+/iu', '', $namaPolos);
    $kataNama = array_values(array_filter((array) preg_split('/\s+/u', $namaPolos)));
    $inisialTentor = strtoupper(
        Str::substr($kataNama[0] ?? 'T', 0, 1).Str::substr($kataNama[1] ?? '', 0, 1)
    ) ?: 'T';

    $gelarTentor = $tentorJawab?->education
        ?: (Str::contains(strtolower($tentorJawab?->job_title ?? ''), 'master') ? 'Master Tentor' : '');

    $sebutDurasi = function (int $menit): string {
        return match (true) {
            $menit < 1 => 'kurang dari 1 menit',
            $menit < 60 => $menit.' menit',
            $menit < 1440 => intdiv($menit, 60).' jam',
            $menit < 43200 => intdiv($menit, 1440).' hari',
            default => intdiv($menit, 43200).' bulan',
        };
    };
    $menitDari = fn ($dari, $sampai): int => max(0, (int) round(($sampai->getTimestamp() - $dari->getTimestamp()) / 60));

    $waktuDiajukan = $ticket->submitted_at ?? $ticket->created_at;
    $durasiJawab = $waktuDiajukan && $jawabanTentor?->sent_at
        ? $sebutDurasi($menitDari($waktuDiajukan, $jawabanTentor->sent_at))
        : null;
@endphp

<div class="mx-auto w-full max-w-[880px] space-y-5">

    {{-- Rel navigasi dan identitas tiket --}}
    <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-3">
        <a href="{{ route('siswa.qualifix') }}"
           class="-ml-1 inline-flex items-center gap-2 rounded-lg px-1 py-1.5 text-[13px] font-bold text-bark-600 transition hover:text-ember-600">
            @include('layouts.partials.icon', ['name' => 'arrow-left', 'class' => 'h-4 w-4'])
            Kembali ke Qualifix
        </a>

        <div class="flex flex-wrap items-center gap-2.5">
            <span class="inline-flex items-center gap-1.5 rounded-lg bg-sandgold px-2.5 py-1.5 text-[11.5px] font-bold text-bronze">
                @include('layouts.partials.icon', ['name' => $ticket->subject?->code === 'MTK' ? 'sigma' : ($ticket->subject?->code === 'FIS' ? 'wind' : 'book-open'), 'class' => 'h-3.5 w-3.5'])
                {{ $ticket->subject?->name ?? 'Mata Pelajaran' }}
            </span>
            <span class="font-mono text-[11.5px] font-medium text-bark-400">#{{ $ticket->ticket_number }}</span>
            <span class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-[11px] font-bold {{ $statusSekarang['kelas'] }}">
                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-current" aria-hidden="true"></span>
                {{ $statusSekarang['label'] }}
            </span>
        </div>
    </div>

    {{-- Pertanyaan --}}
    <article class="rounded-2xl border border-line bg-paper p-5 sm:p-7">
        <p class="flex flex-wrap items-center gap-2 text-[12px] text-muted">
            @if ($ticket->classGroup)
                <span class="font-semibold text-bark-600">{{ $ticket->classGroup->code }}</span>
                <span aria-hidden="true">•</span>
            @endif
            <span>Diajukan {{ $waktuDiajukan ? $sebutDurasi($menitDari($waktuDiajukan, now())) . ' yang lalu' : '-' }}</span>
        </p>

        <h1 class="mt-2.5 text-[23px] font-extrabold leading-[1.22] tracking-tight text-ink sm:text-[27px] break-words [overflow-wrap:anywhere]">
            {{ $ticket->title }}
        </h1>

        <div class="mt-4 rounded-xl bg-shell px-4 py-4 text-[14px] leading-[1.75] text-muted sm:px-5 sm:py-5 break-words [overflow-wrap:anywhere]">
            {!! nl2br(e($ticket->question)) !!}
        </div>

        @if ($lampiranSoal->isNotEmpty())
            <div class="mt-4 space-y-2.5">
                @foreach ($lampiranSoal as $lampiran)
                    @php
                        $berkas = $lampiran->file;
                        $gambar = str_starts_with($berkas->mime_type ?? '', 'image/');
                        $ekstensi = Str::upper(pathinfo($berkas->original_name, PATHINFO_EXTENSION));
                        $ukuran = number_format($berkas->size_bytes / 1024, 1).' KB';
                    @endphp
                    <div class="flex flex-wrap items-center gap-3 rounded-xl border border-line bg-shell px-3.5 py-3">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-paper text-bark-500 ring-1 ring-line">
                            @include('layouts.partials.icon', ['name' => $gambar ? 'image' : 'file-text', 'class' => 'h-5 w-5'])
                        </span>

                        <div class="min-w-0 flex-1">
                            <p class="truncate text-[13px] font-semibold text-bark-700">{{ $berkas->original_name }}</p>
                            <p class="mt-0.5 text-[11.5px] text-bark-400">
                                @if ($gambar)
                                    <span class="sr-only">Foto soal: {{ $berkas->original_name }}</span>
                                    <span aria-hidden="true">{{ $ukuran }} • {{ $ekstensi }}</span>
                                @else
                                    {{ $ekstensi }} · {{ $ukuran }}
                                @endif
                            </p>
                        </div>

                        @if ($gambar)
                            <button type="button"
                                    data-lampiran-thumb
                                    data-lampiran-url="{{ route('siswa.qualifix.file', $berkas->id) }}"
                                    data-lampiran-nama="{{ $berkas->original_name }}"
                                    class="inline-flex items-center gap-2 rounded-lg border border-line bg-paper px-3.5 py-2.5 text-[12px] font-bold text-bark-600 transition hover:bg-sand">
                                @include('layouts.partials.icon', ['name' => 'eye', 'class' => 'h-4 w-4'])
                                Lihat Foto
                            </button>
                        @else
                            <a href="{{ route('siswa.qualifix.file', $berkas->id) }}"
                               target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-2 rounded-lg border border-line bg-paper px-3.5 py-2.5 text-[12px] font-bold text-bark-600 transition hover:bg-sand">
                                @include('layouts.partials.icon', ['name' => 'download', 'class' => 'h-4 w-4'])
                                Buka berkas
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </article>

    {{-- Jawaban dan tindak lanjut --}}
    <article class="rounded-2xl border border-line bg-paper p-5 sm:p-7">
        <h2 class="sr-only">{{ 'Jawaban & Penjelasan Tentor' }}</h2>

        @if ($ticket->answers->isNotEmpty())
            <header class="flex flex-wrap items-start justify-between gap-x-4 gap-y-3">
                <div class="flex min-w-0 items-center gap-3.5">
                    <span class="grid h-12 w-12 shrink-0 place-items-center rounded-full bg-espresso text-[14px] font-bold text-gold">
                        {{ $inisialTentor }}
                    </span>
                    <div class="min-w-0">
                        <p class="text-[15.5px] font-bold leading-snug text-ink">{{ $namaTentor }}</p>
                        <p class="mt-0.5 text-[12px] leading-snug text-bark-400">{{ $tentorJawab?->job_title ?? 'Master Tentor' }}</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @if ($gelarTentor)
                        <span class="inline-flex items-center gap-1.5 rounded-lg bg-sandgold px-2.5 py-1.5 text-[11px] font-bold text-bronze">
                            @include('layouts.partials.icon', ['name' => 'award', 'class' => 'h-3.5 w-3.5'])
                            {{ $gelarTentor }}
                        </span>
                    @endif
                    @if ($durasiJawab)
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-sand px-2.5 py-1.5 text-[11px] font-semibold text-bark-600 ring-1 ring-line">
                            @include('layouts.partials.icon', ['name' => 'zap', 'class' => 'h-3.5 w-3.5'])
                            Dijawab dalam {{ $durasiJawab }}
                        </span>
                    @endif
                </div>
            </header>

            <hr class="mt-5 border-line">

            @foreach ($ticket->answers as $index => $jawaban)
                @if ($index > 0)
                    <hr class="my-6 border-line">
                @endif

                @php
                    // Paragraf terakhir menjadi panel kesimpulan; paragraf sebelumnya jadi langkah bernomor.
                    $blokTeks = array_values(array_filter(
                        array_map('trim', (array) preg_split('/\R\s*\R/u', trim($jawaban->body))),
                        fn ($blok) => $blok !== ''
                    ));
                    $adaKesimpulan = count($blokTeks) > 1;
                    $langkah = $adaKesimpulan ? array_slice($blokTeks, 0, -1) : $blokTeks;
                    $kesimpulan = $adaKesimpulan ? end($blokTeks) : null;
                @endphp

                <div class="mt-5">
                    @foreach ($langkah as $urutan => $paragraf)
                        <div class="flex gap-3.5 {{ $urutan > 0 ? 'mt-4' : '' }}">
                            @if ($adaKesimpulan)
                                <span class="mt-0.5 grid h-6 w-6 shrink-0 place-items-center rounded-md bg-espresso text-[11.5px] font-bold text-white">
                                    {{ $urutan + 1 }}
                                </span>
                            @endif
                            <div class="min-w-0 flex-1 text-[14px] leading-[1.75] text-muted break-words [overflow-wrap:anywhere]">{!! nl2br(e($paragraf)) !!}</div>
                        </div>
                    @endforeach
                </div>

                @if ($kesimpulan)
                    <div class="mt-6 flex gap-4 rounded-xl border-l-4 border-gold bg-sandgold px-4 py-4 sm:px-5">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-gold text-espresso">
                            @include('layouts.partials.icon', ['name' => 'check-circle', 'class' => 'h-5 w-5'])
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="text-[10.5px] font-bold uppercase tracking-[0.14em] text-bronze">Kesimpulan</p>
                            <p class="mt-1.5 text-[16px] font-bold leading-snug text-ink break-words [overflow-wrap:anywhere]">{!! nl2br(e($kesimpulan)) !!}</p>
                        </div>
                    </div>
                @endif

                @if ($jawaban->attachments->isNotEmpty())
                    <div class="mt-5">
                        <p class="text-[11.5px] font-semibold text-bark-400">Coretan pembahasan</p>
                        <div class="mt-2 flex flex-wrap gap-2">
                            @foreach ($jawaban->attachments as $lampiranJawab)
                                @if ($lampiranJawab->file)
                                    <a href="{{ route('siswa.qualifix.file', $lampiranJawab->file->id) }}"
                                       target="_blank" rel="noopener noreferrer"
                                       class="inline-flex items-center gap-1.5 rounded-lg border border-line bg-shell px-3 py-2 text-[11.5px] font-medium text-bark-600 transition hover:bg-sand">
                                        @include('layouts.partials.icon', ['name' => 'image', 'class' => 'h-3.5 w-3.5'])
                                        {{ $lampiranJawab->file->original_name }}
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach
        @else
            {{-- Keadaan belum ada jawaban --}}
            <div class="py-6 text-center">
                <span class="mx-auto grid h-11 w-11 place-items-center rounded-full bg-sand text-bark-400 ring-1 ring-line">
                    @include('layouts.partials.icon', ['name' => 'clock', 'class' => 'h-5 w-5'])
                </span>
                <p class="mt-3 text-[14px] font-bold text-bark-700">Belum ada jawaban</p>
                <p class="mx-auto mt-1.5 max-w-md text-[12.5px] leading-relaxed text-bark-400">
                    @if ($ticket->status === 'menunggu_tentor')
                        Pertanyaanmu masih menunggu Master Tentor. Tiket ini belum ditugaskan, antrean akan segera diproses.
                    @else
                        Master Tentor sedang menyiapkan pembahasan untuk pertanyaanmu.
                    @endif
                </p>
                <a href="{{ route('siswa.qualifix') }}" class="mt-3 inline-block text-[12.5px] font-bold text-ember-600 hover:text-ember-700">
                    Lihat daftar qualifix
                </a>
            </div>
        @endif

        {{-- Pertanyaan lanjutan dari siswa --}}
        @if ($ticket->messages->isNotEmpty())
            <div class="mt-6 border-t border-line pt-5">
                <h3 class="text-[13px] font-bold text-bark-700">Pertanyaan lanjutan</h3>
                <ul class="mt-3 space-y-3">
                    @foreach ($ticket->messages as $pesan)
                        <li class="flex flex-col items-end gap-1">
                            <p class="text-[11px] text-bark-400">
                                {{ $pesan->user_id === auth()->id() ? 'Kamu' : 'Master Tentor' }}
                                <span aria-hidden="true">•</span>
                                {{ $pesan->created_at->diffForHumans() }}
                            </p>
                            <p class="max-w-[92%] rounded-xl rounded-br-sm bg-bark-100 px-3.5 py-2.5 text-[13px] leading-relaxed text-bark-700 break-words [overflow-wrap:anywhere]">
                                {!! nl2br(e($pesan->body)) !!}
                            </p>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Penutup pembahasan --}}
        @if ($ticket->status === 'selesai')
            <div class="mt-6 flex flex-wrap items-center gap-3.5 rounded-xl border-l-4 border-forest-500 bg-forest-50 px-4 py-4">
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-forest-500 text-white">
                    @include('layouts.partials.icon', ['name' => 'check', 'class' => 'h-5 w-5'])
                </span>
                <div class="min-w-0">
                    <p class="text-[14px] font-bold text-forest-700">Pembahasan sudah selesai</p>
                    <p class="mt-0.5 text-[12px] text-forest-600">
                        Disimpan ke arsip latihanmu{{ $ticket->resolved_at ? ' • '.$ticket->resolved_at->diffForHumans() : '' }}.
                    </p>
                </div>
            </div>
        @elseif ($ticket->answers->isNotEmpty())
            <div class="mt-6 flex flex-wrap items-end justify-between gap-x-6 gap-y-4 border-t border-line pt-5">
                <div class="min-w-0">
                    <p class="text-[14.5px] font-bold text-ink">Apakah penjelasan ini sudah jelas?</p>
                    <p class="mt-1 text-[12.5px] text-bark-400">Tandai selesai untuk menyimpan ke arsip latihanmu.</p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <button type="button" data-tanya-lanjutan
                            class="inline-flex items-center gap-2 rounded-xl border border-line bg-sand px-4 py-3 text-[12.5px] font-bold text-bark-600 transition hover:bg-bark-100">
                        @include('layouts.partials.icon', ['name' => 'help-circle', 'class' => 'h-4 w-4'])
                        Tanya Lanjutan
                    </button>

                    <form action="{{ route('siswa.qualifix.paham', $ticket->id) }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center gap-2 rounded-xl bg-gold px-4 py-3 text-[12.5px] font-bold text-espresso transition hover:bg-palegold">
                            @include('layouts.partials.icon', ['name' => 'check', 'class' => 'h-4 w-4'])
                            Tandai Selesai &amp; Paham
                        </button>
                    </form>
                </div>
            </div>
        @endif

        {{-- Kolom pesan lanjutan --}}
        @if ($ticket->status === 'sedang_dibahas')
            <form action="{{ route('siswa.qualifix.pesan', $ticket->id) }}" method="POST" class="mt-5">
                @csrf
                <label for="pesan-lanjutan" class="sr-only">Tulis pesan atau pertanyaan lanjutan</label>
                <div class="flex flex-col gap-2.5 sm:flex-row">
                    <input type="text" name="body" id="pesan-lanjutan" value="{{ old('body') }}" maxlength="2000"
                           placeholder="Tulis pesan atau pertanyaan lanjutan jika ada langkah yang belum dipahami…"
                           class="min-w-0 flex-1 rounded-xl border border-line bg-shell px-4 py-3.5 text-[13px] text-bark-700 placeholder:text-bark-300 focus:border-gold focus:outline-none focus:ring-2 focus:ring-palegold">
                    <button type="submit"
                            class="shrink-0 rounded-xl bg-espresso px-5 py-3.5 text-[13px] font-bold text-white transition hover:bg-bark-800">
                        Kirim Pesan
                    </button>
                </div>
                @error('body')
                    <p class="mt-2 text-[12px] font-medium text-ember-600">{{ $message }}</p>
                @enderror
            </form>
        @endif
    </article>
</div>

{{-- Pratinjau lampiran --}}
<div id="lampiran-lightbox" hidden role="dialog" aria-modal="true" aria-label="Pratinjau lampiran"
     class="fixed inset-0 z-50 flex items-center justify-center bg-espresso/85 p-4">
    <figure class="flex max-h-full w-full max-w-3xl flex-col overflow-hidden rounded-2xl bg-paper p-4">
        <figcaption class="mb-3 flex items-center justify-between gap-3">
            <span id="lampiran-lightbox-nama" class="truncate text-[13px] font-semibold text-bark-700"></span>
            <button type="button" data-lampiran-tutup
                    class="inline-flex items-center gap-1.5 rounded-lg border border-line px-3 py-2 text-[12px] font-bold text-bark-600 transition hover:bg-sand">
                @include('layouts.partials.icon', ['name' => 'x', 'class' => 'h-3.5 w-3.5'])
                Tutup
            </button>
        </figcaption>
        <img id="lampiran-lightbox-gambar" alt="" class="mx-auto min-h-0 w-auto max-h-[72vh] rounded-lg object-contain">
    </figure>
</div>

<script>
    (function () {
        const lightbox = document.getElementById('lampiran-lightbox');
        if (!lightbox) return;

        const gambar = document.getElementById('lampiran-lightbox-gambar');
        const nama = document.getElementById('lampiran-lightbox-nama');
        const tombolTutup = lightbox.querySelector('[data-lampiran-tutup]');
        let pemicu = null;

        const tutup = function () {
            lightbox.hidden = true;
            gambar.removeAttribute('src');
            if (pemicu) pemicu.focus();
        };

        document.querySelectorAll('[data-lampiran-thumb]').forEach(function (tombol) {
            tombol.addEventListener('click', function () {
                pemicu = tombol;
                gambar.src = tombol.dataset.lampiranUrl;
                gambar.alt = tombol.dataset.lampiranNama;
                nama.textContent = tombol.dataset.lampiranNama;
                lightbox.hidden = false;
                tombolTutup.focus();
            });
        });

        tombolTutup.addEventListener('click', tutup);
        lightbox.addEventListener('click', function (event) {
            if (event.target === lightbox) tutup();
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !lightbox.hidden) tutup();
        });

        document.querySelectorAll('[data-tanya-lanjutan]').forEach(function (tombol) {
            tombol.addEventListener('click', function () {
                const kolom = document.getElementById('pesan-lanjutan');
                if (!kolom) return;
                kolom.scrollIntoView({ block: 'center' });
                kolom.focus({ preventScroll: true });
            });
        });
    })();
</script>

<x-flash-toast />
@endsection

