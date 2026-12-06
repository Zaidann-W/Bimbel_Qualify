@extends('layouts.admin')

@section('title', 'Detail Calon Siswa')

@section('content')
@php
    $pendaftar = $pendaftar ?? null;

    if (! $pendaftar) {
        abort(404, 'Calon siswa tidak ditemukan.');
    }

    $kode = $pendaftar->registration_number;
    $batch = $pendaftar->batch;
    $createdAt = $pendaftar->created_at;

    $bulanId = [
        'Jan' => 'Jan', 'Feb' => 'Feb', 'Mar' => 'Mar', 'Apr' => 'Apr',
        'Mei' => 'Mei', 'Jun' => 'Jun', 'Jul' => 'Jul', 'Agu' => 'Agu',
        'Sep' => 'Sep', 'Okt' => 'Okt', 'Nov' => 'Nov', 'Des' => 'Des',
    ];

    $tglDaftar = $createdAt
        ? $createdAt->format('d') . ' ' . ($bulanId[$createdAt->format('M')] ?? $createdAt->format('M')) . ' ' . $createdAt->format('Y')
        : '-';

    $statusLabel = match ($pendaftar->status) {
        'menunggu_review' => 'Menunggu Review',
        'perlu_perbaikan' => 'Perlu Perbaikan Berkas',
        'diterima' => 'Diterima Menjadi Siswa',
        'ditolak' => 'Tolak Pendaftaran',
        'batal' => 'Tolak Pendaftaran',
        default => 'Menunggu Review',
    };

    $statusKelas = match ($pendaftar->status) {
        'menunggu_review' => 'bg-sandgold text-bronze',
        'perlu_perbaikan' => 'bg-ember-100 text-ember-700',
        'diterima' => 'bg-sand text-muted',
        'ditolak', 'batal' => 'bg-white text-ember-700 ring-1 ring-ember-200',
        default => 'bg-sandgold text-bronze',
    };

    $jenjangKelas = $pendaftar->education_level
        ? trim($pendaftar->education_level . ($pendaftar->school_grade ? ' Kelas ' . $pendaftar->school_grade : ''))
        : '-';

    $tglLahir = $pendaftar->birth_date
        ? $pendaftar->birth_date->format('d M Y') . ', ' . $pendaftar->birth_place
        : '-';
@endphp

<section class="bg-white px-4 pb-5 pt-5 sm:px-6">
    <div class="max-w-2xl">
        <p class="flex flex-wrap items-center gap-2.5">
            <span class="rounded-md bg-sandgold px-2.5 py-1.5 text-[10px] font-bold uppercase leading-none tracking-[0.14em] text-bronze">
                Modul 5.3 Admisi
            </span>
            <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-gold"></span>
            <span class="text-[11.5px] font-semibold text-muted">Bimbel QUALIFY T.A. 2024/2025</span>
        </p>
        <h1 class="mt-3 text-[28px] font-extrabold leading-[1.12] tracking-tight text-ink sm:text-[32px]">
            Verifikasi &amp; Pengelolaan Pendaftaran Siswa
        </h1>
        <p class="mt-3 max-w-xl text-[13.5px] leading-relaxed text-muted">
            Pemeriksaan formulir pendaftaran masuk, verifikasi berkas &amp; bukti transfer, penetapan status siswa (Menunggu, Perlu Perbaikan, Diterima, Ditolak), dan aktivasi akun.
        </p>
    </div>

    <?php /*  Remah roti & aksi atas */ ?>
    <div class="mt-5 flex flex-wrap items-center justify-between gap-x-4 gap-y-3 border-t border-line pt-4">
        <p class="flex flex-wrap items-center gap-2 text-[12.5px] leading-snug">
            <a href="{{ route('admin.pendaftaran') }}" class="font-medium text-muted transition hover:text-espresso hover:underline">Pendaftaran Siswa</a>
            <span class="text-bark-300">/</span>
            <span class="font-semibold text-ink">Detail Calon Siswa ({{ $kode }})</span>
        </p>

        <div class="flex flex-wrap items-center gap-2.5">
            <span class="inline-flex items-center gap-2 rounded-full bg-white px-3 py-2 text-[11.5px] font-semibold leading-none text-muted ring-1 ring-line">
                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-gold"></span>
                {{ $batch ? $batch->name : '-' }} {{ $batch ? 'Gelombang ' . $batch->wave_number : '' }}
            </span>
        </div>
    </div>

    <?php /*  Kartu identitas calon siswa */ ?>
    <section class="mt-4 rounded-2xl border border-line border-t-[3px] border-t-gold bg-white p-5">
        <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
            <div class="flex min-w-0 items-start gap-4">
                <span class="relative grid h-14 w-14 shrink-0 place-items-center rounded-xl bg-espresso text-[17px] font-extrabold tracking-wide text-white">
                    AP
                    <span class="absolute -bottom-1.5 -right-1.5 grid h-6 w-6 place-items-center rounded-full bg-gold text-espresso ring-2 ring-white">
                        @include('layouts.partials.icon', ['name' => 'camera', 'class' => 'h-3.5 w-3.5'])
                    </span>
                </span>

                <div class="min-w-0">
                    <p class="flex flex-wrap items-center gap-2.5">
                        <span class="text-[21px] font-extrabold leading-tight tracking-tight text-ink">{{ $pendaftar->full_name }}</span>
                        <span class="inline-flex items-center gap-1.5 rounded-lg {{ $statusKelas }} text-[10.5px] font-bold leading-none">
                            <span class="h-1.5 w-1.5 rounded-full bg-bronze"></span>
                            {{ $statusLabel }}
                        </span>
                    </p>
                    <p class="mt-2.5 flex flex-wrap items-center gap-x-4 gap-y-1.5 text-[11.5px] leading-snug text-muted">
                        <span class="inline-flex items-center gap-1.5">
                            @include('layouts.partials.icon', ['name' => 'clipboard-form', 'class' => 'h-3.5 w-3.5 text-bark-300'])
                            {{ $kode }}
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            @include('layouts.partials.icon', ['name' => 'calendar', 'class' => 'h-3.5 w-3.5 text-bark-300'])
                            Tgl Daftar: {{ $tglDaftar }}
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            @include('layouts.partials.icon', ['name' => 'map-pin', 'class' => 'h-3.5 w-3.5 text-bark-300'])
                            {{ $batch ? $batch->name : 'Cabang' }}
                        </span>
                    </p>
                </div>
            </div>

            <div class="flex shrink-0 flex-wrap gap-2">
                <form action="{{ route('admin.pendaftaran.status', $pendaftar->registration_number) }}" method="POST" class="inline">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="ditolak">
                    <textarea name="review_note" placeholder="Alasan penolakan (wajib diisi)..." class="mt-2 w-full rounded-lg border border-line bg-sand px-3 py-2 text-[12px] text-ink focus:ring-2 focus:ring-gold focus:border-gold outline-none"></textarea>
                    <button type="submit"
                            onclick="return confirm('Yakin ingin menolak pendaftaran ini?')"
                            class="inline-flex items-center gap-2 rounded-lg border border-line bg-white px-3.5 py-2.5 text-[12.5px] font-semibold text-espresso transition hover:bg-sand">
                        @include('layouts.partials.icon', ['name' => 'x', 'class' => 'h-4 w-4 text-ember-600'])
                        Tolak Pendaftaran
                    </button>
                </form>

                <form action="{{ route('admin.pendaftaran.status', $pendaftar->registration_number) }}" method="POST" class="inline">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="perlu_perbaikan">
                    <textarea name="review_note" placeholder="Apa yang perlu diperbaiki (wajib diisi)..." class="mt-2 w-full rounded-lg border border-line bg-sand px-3 py-2 text-[12px] text-ink focus:ring-2 focus:ring-gold focus:border-gold outline-none"></textarea>
                    <button type="submit"
                            onclick="return confirm('Yakin ingin meminta perbaikan berkas?')"
                            class="inline-flex items-center gap-2 rounded-lg border border-gold bg-sandgold px-3.5 py-2.5 text-[12.5px] font-semibold text-bronze transition hover:bg-palegold">
                        @include('layouts.partials.icon', ['name' => 'refresh', 'class' => 'h-4 w-4'])
                        Minta Perbaikan Berkas
                    </button>
                </form>

                <form action="{{ route('admin.pendaftaran.status', $pendaftar->registration_number) }}" method="POST" class="inline">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="diterima">
                    <textarea name="review_note" placeholder="Catatan (opsional)..." class="hidden"></textarea>
                    <button type="submit"
                            onclick="return confirm('Yakin ingin menerima pendaftaran ini?')"
                            class="inline-flex items-center gap-2 rounded-lg bg-gold px-3.5 py-2.5 text-[12.5px] font-bold text-espresso transition hover:bg-palegold">
                        @include('layouts.partials.icon', ['name' => 'user-check', 'class' => 'h-4 w-4'])
                        Terima &amp; Terbitkan Akun
                    </button>
                </form>
            </div>
        </div>
    </section>
</section>

<div class="px-4 py-5 sm:px-6">
    <div class="grid grid-cols-1 gap-5">

        <?php /*  Konten utama */ ?>
        <div class="space-y-5">

            <?php /*  Alasan penolakan / review admin (ditampilkan bila ada catatan) */ ?>
            @if ($pendaftar->status_reason)
                <section class="rounded-2xl border border-line @if ($pendaftar->status === 'ditolak' || $pendaftar->status === 'batal') border-t-ember-300 @elseif ($pendaftar->status === 'perlu_perbaikan') border-t-gold @else border-t-line @endif bg-white p-5">
                    <header class="flex min-w-0 items-start gap-3">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-ember-50 text-ember-700">
                            @include('layouts.partials.icon', ['name' => 'siren', 'class' => 'h-4.5 w-4.5'])
                        </span>
                        <div class="min-w-0">
                            <h2 class="text-[15.5px] font-bold leading-snug text-ink">
                                @if ($pendaftar->status === 'ditolak' || $pendaftar->status === 'batal')
                                    Alasan Penolakan Pendaftaran
                                @elseif ($pendaftar->status === 'perlu_perbaikan')
                                    Alasan Permintaan Perbaikan Berkas
                                @else
                                    Catatan Review Admin
                                @endif
                            </h2>
                            <p class="mt-0.5 text-[11.5px] leading-snug text-muted">Diberikan oleh admin saat menetapkan status pendaftaran ini.</p>
                        </div>
                    </header>
                    <div class="mt-5">
                        <p class="break-words text-[13.5px] leading-snug text-ink">{{ $pendaftar->status_reason }}</p>
                    </div>
                </section>
            @endif

            <?php /*  Info calon siswa */ ?>
            <section class="rounded-2xl border border-line bg-white p-5">
                <header class="flex flex-wrap items-start justify-between gap-x-4 gap-y-3">
                    <div class="flex min-w-0 items-start gap-3">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-sand text-ink">
                            @include('layouts.partials.icon', ['name' => 'user', 'class' => 'h-4.5 w-4.5'])
                        </span>
                        <div class="min-w-0">
                            <h2 class="text-[15.5px] font-bold leading-snug text-ink">Informasi Calon Siswa &amp; Kontak</h2>
                            <p class="mt-0.5 text-[11.5px] leading-snug text-muted">Data demografis tervalidasi dari rapor &amp; dokumen asli</p>
                        </div>
                    </div>
                    <span class="shrink-0 rounded-md bg-sand px-2.5 py-1.5 text-[10.5px] font-bold leading-none text-muted">
                        {{ $pendaftar->education_level }} {{ $pendaftar->school_grade }}
                    </span>
                </header>

                <dl class="mt-5 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-2 lg:grid-cols-3">
                    <div class="min-w-0">
                        <dt class="text-[9.5px] font-bold uppercase tracking-[0.12em] text-muted">Asal Sekolah</dt>
                        <dd class="mt-1.5 break-words text-[13.5px] font-semibold leading-snug text-ink">{{ $pendaftar->school_name ?: '-' }}</dd>
                    </div>
                    <div class="min-w-0">
                        <dt class="text-[9.5px] font-bold uppercase tracking-[0.12em] text-muted">Jenjang &amp; Kelas</dt>
                        <dd class="mt-1.5 break-words text-[13.5px] font-semibold leading-snug text-ink">{{ $jenjangKelas }}</dd>
                    </div>
                    <div class="min-w-0">
                        <dt class="text-[9.5px] font-bold uppercase tracking-[0.12em] text-muted">No. WhatsApp Siswa</dt>
                        <dd class="mt-1.5 break-words text-[13.5px] font-semibold leading-snug text-bronze">
                            <span class="inline-flex items-center gap-1.5">
                                @include('layouts.partials.icon', ['name' => 'message-circle', 'class' => 'h-3.5 w-3.5'])
                                {{ $pendaftar->phone_wa ?: '-' }}
                            </span>
                        </dd>
                    </div>
                    <div class="min-w-0">
                        <dt class="text-[9.5px] font-bold uppercase tracking-[0.12em] text-muted">Tempat, Tanggal Lahir</dt>
                        <dd class="mt-1.5 break-words text-[13.5px] font-semibold leading-snug text-ink">{{ $tglLahir }}</dd>
                    </div>

                    <div class="min-w-0 sm:col-span-2 lg:col-span-3">
                        <dt class="text-[9.5px] font-bold uppercase tracking-[0.12em] text-muted">Alamat Domisili Siswa</dt>
                        <dd class="mt-1.5 text-[13.5px] font-semibold leading-snug text-ink">
                            {{ $pendaftar->address ?: '-' }}
                        </dd>
                    </div>
                </dl>
            </section>

            <?php /*  Orang tua / wali */ ?>
            <section class="rounded-2xl border border-line bg-white p-5">
                <header class="flex min-w-0 items-start gap-3">
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-sandgold text-bronze">
                        @include('layouts.partials.icon', ['name' => 'users', 'class' => 'h-4.5 w-4.5'])
                    </span>
                    <div class="min-w-0">
                        <h2 class="text-[15.5px] font-bold leading-snug text-ink">Data Orang Tua / Wali</h2>
                        <p class="mt-0.5 text-[11.5px] leading-snug text-muted">Penanggung jawab keuangan &amp; siswa</p>
                    </div>
                </header>

                <dl class="mt-5 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-3">
                    <div class="min-w-0">
                        <dt class="text-[9.5px] font-bold uppercase tracking-[0.12em] text-muted">Nama Ayah / Wali</dt>
                        <dd class="mt-1.5 text-[13.5px] font-semibold leading-snug text-ink">{{ $pendaftar->guardian_name ?: '-' }}</dd>
                    </div>
                    <div class="min-w-0">
                        <dt class="text-[9.5px] font-bold uppercase tracking-[0.12em] text-muted">No. WhatsApp Wali</dt>
                        <dd class="mt-1.5 text-[13.5px] font-semibold leading-snug text-bronze">
                            <span class="inline-flex items-center gap-1.5">
                                @include('layouts.partials.icon', ['name' => 'message-circle', 'class' => 'h-3.5 w-3.5'])
                                {{ $pendaftar->guardian_phone ?: '-' }}
                            </span>
                        </dd>
                    </div>
                    <div class="min-w-0">
                        <dt class="text-[9.5px] font-bold uppercase tracking-[0.12em] text-muted">Alamat Email Wali</dt>
                        <dd class="mt-1.5 break-words text-[13.5px] font-semibold leading-snug text-ink">{{ $pendaftar->email ?: '-' }}</dd>
                        @unless ($pendaftar->email)
                            {{-- Pendaftaran lama belum menyimpan email; tanpa email Xendit menolak pembuatan invoice. --}}
                            <form action="{{ route('admin.pendaftaran.email', $pendaftar->registration_number) }}" method="POST" class="mt-2 flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <input type="email" name="email" required placeholder="email wali"
                                       class="w-full rounded-lg border border-line bg-sand px-2.5 py-1.5 text-[12px] text-ink placeholder:text-muted/60 focus:border-gold focus:outline-none">
                                <button type="submit"
                                        class="shrink-0 rounded-lg border border-line bg-white px-2.5 py-1.5 text-[12px] font-semibold text-espresso transition hover:bg-sand">
                                    Simpan
                                </button>
                            </form>
                            <p class="mt-1.5 text-[11px] leading-snug text-ember-700">Email wajib diisi agar link pembayaran Xendit bisa dibuat.</p>
                        @endunless
                    </div>
                </dl>
            </section>

            <?php /*  Berkas */ ?>
            <section class="rounded-2xl border border-line bg-white p-5">
                <header class="flex flex-wrap items-start justify-between gap-x-4 gap-y-3">
                    <div class="flex min-w-0 items-start gap-3">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-sand text-ink">
                            @include('layouts.partials.icon', ['name' => 'file-text', 'class' => 'h-4.5 w-4.5'])
                        </span>
                        <div class="min-w-0">
                            <h2 class="text-[15.5px] font-bold leading-snug text-ink">Berkas Persyaratan &amp; Verifikasi Dokumen</h2>
                            <p class="mt-0.5 text-[11.5px] leading-snug text-muted">Tinjau keabsahan dokumen fisik yang diunggah oleh pendaftar</p>
                        </div>
                    </div>
                    <span class="shrink-0 text-[11.5px] font-bold leading-none text-bronze">
                        {{ $pendaftar->documents->count() }} Dari 2 Diunggah
                    </span>
                </header>

                <ul class="mt-5 space-y-3">
                    @forelse ($pendaftar->documents as $berkas)
                        @php
                            $labelMap = [
                                'rapor' => 'Scan Rapor Terakhir',
                                'pas_foto' => 'Pas Foto 3x4 Siswa',
                                'kk_ktp' => 'Scan Kartu Keluarga &amp; KTP Wali',
                                'surat_komitmen' => 'Surat Komitmen Belajar &amp; Tata Tertib',
                            ];
                            $label = $labelMap[$berkas->type] ?? ucfirst($berkas->type);
                            $fileName = $berkas->file ? $berkas->file->original_name : '-';
                        @endphp
                        <li class="flex flex-wrap items-center gap-x-4 gap-y-3 rounded-xl border border-line bg-cream px-4 py-3.5">
                            <span class="grid h-12 w-12 shrink-0 place-items-center rounded-lg border border-line bg-white text-[10px] font-extrabold tracking-wide text-espresso">
                                @php echo strtoupper(substr($berkas->type, 0, 3)); @endphp
                            </span>

                            <div class="min-w-0 flex-1 basis-56">
                                <p class="flex flex-wrap items-center gap-2">
                                    <span class="text-[13.5px] font-bold leading-snug text-ink">{{ $label }}</span>
                                    <span class="rounded-md px-2 py-1 text-[10px] font-bold leading-none bg-sandgold text-bronze">{{ ucfirst($berkas->status) }}</span>
                                </p>
                                <p class="mt-1.5 truncate text-[11.5px] leading-snug text-muted">{{ $fileName }}</p>
                            </div>

                            @if ($berkas->file)
                                <a href="{{ route('admin.pendaftaran.dokumen', [$pendaftar->registration_number, $berkas->id]) }}"
                                   target="_blank" rel="noopener noreferrer"
                                   class="ml-auto inline-flex shrink-0 items-center gap-1.5 rounded-lg border border-line bg-white px-3.5 py-2.5 text-[12.5px] font-semibold text-espresso transition hover:bg-sand">
                                    @include('layouts.partials.icon', ['name' => 'eye', 'class' => 'h-4 w-4'])
                                    Lihat
                                </a>
                            @else
                                <button type="button" disabled
                                        class="ml-auto inline-flex shrink-0 items-center gap-1.5 rounded-lg border border-line bg-sand px-3.5 py-2.5 text-[12.5px] font-semibold text-muted cursor-not-allowed">
                                    @include('layouts.partials.icon', ['name' => 'eye', 'class' => 'h-4 w-4'])
                                    Lihat
                                </button>
                            @endif
                        </li>
                    @empty
                        <li class="rounded-xl border border-line bg-cream px-4 py-3.5 text-center text-[12.5px] text-muted">
                            Belum ada berkas yang diunggah.
                        </li>
                    @endforelse
                </ul>
            </section>
            <?php /*  Keuangan & Tagihan */ ?>
            <section class="rounded-2xl border border-line bg-white p-5">
                <header class="flex min-w-0 items-start gap-3">
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-sandgold text-bronze">
                        @include('layouts.partials.icon', ['name' => 'wallet', 'class' => 'h-4.5 w-4.5'])
                    </span>
                    <div class="min-w-0">
                        <h2 class="text-[15px] font-bold leading-snug text-ink">Keuangan &amp; Tagihan</h2>
                        <p class="mt-0.5 text-[11.5px] leading-snug text-muted">Rincian invoice gelombang 1</p>
                    </div>
                </header>

                <div class="mt-4 space-y-3">
                    <div class="rounded-xl border border-line bg-cream px-3.5 py-3">
                        <div class="flex items-start justify-between gap-3">
                            <p class="min-w-0 text-[11.5px] font-medium leading-snug text-muted">Biaya Formulir &amp; Tes</p>
                            <span class="shrink-0 rounded-md @if ($pendaftar->payment_status === 'lunas') bg-emerald-50 text-emerald-600 @else bg-sandgold text-bronze @endif px-2 py-1 text-[10px] font-bold leading-none">
                                @if ($pendaftar->payment_status === 'lunas')
                                    Lunas
                                @elseif ($pendaftar->payment_status === 'menunggu_verifikasi')
                                    Menunggu Verifikasi
                                @elseif ($pendaftar->payment_status === 'ditolak')
                                    Ditolak
                                @else
                                    Belum Dibayar
                                @endif
                            </span>
                        </div>
                        <p class="mt-1.5 text-[17px] font-extrabold leading-none tracking-tight tabular-nums text-ink">
                            @php echo $pendaftar->xendit_invoice_url ? 'Link Tersedia' : '-'; @endphp
                        </p>
                        <p class="mt-2 text-[11px] leading-snug text-muted">
                            @if ($pendaftar->payment_status !== 'diterima' || $pendaftar->status !== 'diterima')
                                Invoice akan terbit setelah pendaftaran disetujui admin.
                            @elseif ($pendaftar->payment_status === 'lunas')
                                Pembayaran telah lunas.
                            @elseif ($pendaftar->xendit_invoice_url)
                                Link pembayaran siap dikirim ke wali via WhatsApp.
                            @else
                                Klik tombol di bawah untuk membuat link pembayaran Xendit.
                            @endif
                        </p>

                        <!-- Lihat bukti pembayaran yang diunggah pendaftar -->
                        @if ($pendaftar->payment_proof_path)
                            <div class="mt-3 rounded-xl border border-line bg-white p-3">
                                <p class="text-[11px] font-bold uppercase tracking-[0.1em] text-muted mb-2">Bukti Pembayaran</p>
                                <a href="{{ route('admin.pendaftaran.bukti-pembayaran', $pendaftar->registration_number) }}"
                                   target="_blank" rel="noopener noreferrer"
                                   class="inline-flex items-center gap-2 rounded-lg border border-line bg-white px-3.5 py-2.5 text-[12.5px] font-semibold text-espresso transition hover:bg-sand">
                                    @include('layouts.partials.icon', ['name' => 'eye', 'class' => 'h-4 w-4'])
                                    Lihat Bukti Transfer
                                </a>
                            </div>
                        @endif

                        <!-- Verifikasi pembayaran manual (cadangan bila webhook Xendit belum diterima) -->
                        @if ($pendaftar->status === 'diterima' && $pendaftar->payment_status !== 'lunas')
                            <form action="{{ route('admin.pendaftaran.pembayaran', $pendaftar->registration_number) }}" method="POST" class="mt-3">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="payment_status" value="lunas">
                                <textarea name="review_note" placeholder="Catatan verifikasi (opsional)..." class="hidden"></textarea>
                                <button type="submit"
                                        onclick="return confirm('Tandai pembayaran pendaftaran ini sebagai LUNAS?')"
                                        class="inline-flex items-center gap-2 w-full sm:w-auto rounded-lg border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 text-[12.5px] font-bold text-emerald-700 transition hover:bg-emerald-100">
                                    @include('layouts.partials.icon', ['name' => 'check-circle', 'class' => 'h-4 w-4'])
                                    Tandai Lunas
                                </button>
                            </form>
                        @endif

                        <!-- Tombol generate link -->
                        @if ($pendaftar->status === 'diterima' && $pendaftar->payment_status !== 'lunas' && ! $pendaftar->xendit_invoice_url)
                            <form action="{{ route('admin.pendaftaran.link-pembayaran', $pendaftar->registration_number) }}" method="POST" class="mt-3">
                                @csrf
                                <button type="submit"
                                        class="inline-flex items-center gap-2 w-full sm:w-auto rounded-lg bg-gold px-3.5 py-2.5 text-[12.5px] font-bold text-espresso transition hover:bg-palegold">
                                    @include('layouts.partials.icon', ['name' => 'zap', 'class' => 'h-4 w-4'])
                                    Buat Link Pembayaran Xendit
                                </button>
                            </form>
                        @endif

                        <!-- Tampilkan link jika sudah ada -->
                        @if ($pendaftar->xendit_invoice_url)
                            <div class="mt-3 rounded-xl border border-line bg-white p-3">
                                <p class="text-[11px] font-bold uppercase tracking-[0.1em] text-muted mb-2">Link Pembayaran Xendit</p>
                                <div class="flex items-center gap-2">
                                    <input type="text" value="{{ $pendaftar->xendit_invoice_url }}"
                                           readonly
                                           class="flex-1 rounded-lg border border-line bg-sand px-3 py-2 text-[12px] font-mono text-bronze">
                                    <button type="button"
                                            onclick="copyLink(this)"
                                            class="rounded-lg border border-line bg-white px-3 py-2 text-[12px] font-semibold text-espresso transition hover:bg-sand">
                                        Salin
                                    </button>
                                </div>
                                <a href="https://wa.me/{{ str_replace(['+', ' ', '-'], '', $pendaftar->guardian_phone ?: $pendaftar->phone_wa) }}?text={{ urlencode('Halo, ini link pembayaran pendaftaran '.$pendaftar->registration_number.' Bimbel QUALIFY: '.$pendaftar->xendit_invoice_url) }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="mt-2 inline-flex items-center gap-2 w-full sm:w-auto rounded-lg border border-gold bg-sandgold px-3.5 py-2.5 text-[12.5px] font-bold text-bronze transition hover:bg-palegold">
                                    @include('layouts.partials.icon', ['name' => 'message-circle', 'class' => 'h-4 w-4'])
                                    Kirim via WhatsApp
                                </a>
                            </div>
                            <script>
                                function copyLink(btn) {
                                    const input = btn.previousElementSibling;
                                    input.select();
                                    document.execCommand('copy');
                                    const orig = btn.innerHTML;
                                    btn.innerHTML = 'Disalin!';
                                    btn.classList.replace('text-espresso', 'text-emerald-600');
                                    setTimeout(() => {
                                        btn.innerHTML = orig;
                                        btn.classList.replace('text-emerald-600', 'text-espresso');
                                    }, 1500);
                                }
                            </script>
                        @endif
                    </div>
                </div>
            </section>

            <?php /*  Rombel / Kelas */ ?>
            <section class="rounded-2xl border border-line bg-white p-5">
                <header class="flex min-w-0 items-start gap-3">
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-sandgold text-bronze">
                        @include('layouts.partials.icon', ['name' => 'layout-grid', 'class' => 'h-4.5 w-4.5'])
                    </span>
                    <div class="min-w-0">
                        <h2 class="text-[15px] font-bold leading-snug text-ink">Rombel / Kelas Siswa</h2>
                        <p class="mt-0.5 text-[11.5px] leading-snug text-muted">Penetapan rombel tempat siswa mengikuti pembelajaran</p>
                    </div>
                </header>

                <div class="mt-4 rounded-xl border border-line bg-cream px-3.5 py-3">
                    <div class="flex items-start justify-between gap-3">
                        <p class="min-w-0 text-[11.5px] font-medium leading-snug text-muted">Rombel Terkait</p>
                        <span class="shrink-0 rounded-md px-2 py-1 text-[10px] font-bold leading-none
                            @php
                                $rombelAdmin = $pendaftar->student?->enrollments->firstWhere('status', 'aktif')?->classGroup?->code;
                                echo $rombelAdmin ? 'bg-emerald-50 text-emerald-600' : 'bg-sandgold text-bronze';
                            @endphp
                        >
                            @php echo $rombelAdmin ?: 'Belum ditentukan'; @endphp
                        </span>
                    </div>
                    @if (!$rombelAdmin)
                        <p class="mt-2 text-[11px] leading-snug text-muted">
                            Siswa belum tergabung ke rombel apa pun. Tetapkan melalui
                            @if ($pendaftar->student)
                                <a href="{{ route('admin.dataSiswa.edit', $pendaftar->student) }}"
                                   class="font-semibold text-espresso hover:underline">Data Siswa</a>
                            @else
                                <span class="font-semibold text-espresso">Data Siswa</span>
                            @endif
                            atau tunggu sampai wali menyelesaikan pembuatan akun.
                        </p>
                    @else
                        <p class="mt-2 text-[11px] leading-snug text-muted">
                            Siswa sudah terdaftar aktif di rombel
                            <strong>{{ $rombelAdmin }}</strong>.
                        </p>
                    @endif
                </div>
            </section>

        </div>
    </div>
</div>
@endsection
