@extends('layouts.main')

@section('title', 'Status Pendaftaran — Bimbel QUALIFY')
@section('meta_description', 'Lihat status pendaftaran calon siswa Bimbel QUALIFY.')

@section('content')
    <section class="relative overflow-hidden bg-cream py-24">
        <div class="relative mx-auto max-w-[1400px] px-6 lg:px-12">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-[13px] text-muted mb-8">
                <a href="{{ url('/') }}" class="hover:text-ink transition-colors">Beranda</a>
                @include('partials.icon', ['name' => 'chevron-right', 'size' => 14, 'class' => 'shrink-0 text-ink/35'])
                <a href="{{ route('cek.status') }}" class="hover:text-ink transition-colors">Cek Status</a>
                @include('partials.icon', ['name' => 'chevron-right', 'size' => 14, 'class' => 'shrink-0 text-ink/35'])
                <span class="font-semibold text-ink" aria-current="page">Hasil</span>
            </nav>

            <div class="max-w-[600px] mx-auto">
                <div class="bg-paper border border-line/60 rounded-[24px] p-8 sm:p-12 text-center shadow-[0_10px_30px_-22px_rgba(42,26,14,0.35)]">
                    @php
                        $isDitolak = $application->status === 'ditolak';
                        $isPerbaikan = $application->status === 'perlu_perbaikan';
                        $isDiterima = $application->status === 'diterima';
                        $isMenunggu = in_array($application->status, ['menunggu_review', 'perlu_perbaikan'], true);
                    @endphp

                    <!-- Nomor registrasi sebagai anchor visual -->
                    <div class="flex items-baseline justify-center gap-2 mb-8">
                        <span class="text-[13px] font-semibold text-muted uppercase tracking-wider">
                            Nomor Registrasi
                        </span>
                        <p class="text-4xl font-extrabold text-gold leading-none">{{ $application->registration_number }}</p>
                    </div>

                    @if ($isDitolak)
                        <span class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-ember-50 text-ember-600 mb-6">
                            @include('partials.icon', ['name' => 'x-circle', 'size' => 24, 'stroke' => 2])
                        </span>

                        <h2 class="text-[28px] sm:text-[32px] font-extrabold leading-tight text-ink mb-3">
                            Pendaftaran Ditolak
                        </h2>

                        <p class="text-[16px] sm:text-[17px] leading-[1.75] text-muted mb-6">
                            Pendaftaran Anda tidak dapat dilanjutkan. Admin memberikan alasan berikut:
                        </p>

                        <div class="rounded-xl border border-ember-100 bg-ember-50 p-4 mb-6 text-ember-700">
                            <p class="text-[14px] leading-[1.7]">
                                {{ $application->status_reason ?? 'Tidak ada catatan tambahan dari admin.' }}
                            </p>
                        </div>

                        <p class="text-[14px] leading-[1.7] text-muted mb-8">
                            Silakan hubungi admin Bimbel QUALIFY melalui WhatsApp untuk info lebih lanjut atau ajukan pendaftaran baru.
                        </p>

                        <a href="{{ route('registrasi') }}"
                           class="flex items-center justify-center gap-2 bg-espresso hover:bg-[#3a2515] text-paper font-bold text-[15px] px-6 py-3.5 rounded-xl transition-colors w-full sm:w-auto mx-auto mb-4">
                            @include('partials.icon', ['name' => 'arrow-right', 'size' => 16, 'class' => 'h-4 w-4'])
                            Daftar Ulang
                        </a>

                    @elseif ($isPerbaikan)
                        <span class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-gold/10 text-bronze mb-6">
                            @include('partials.icon', ['name' => 'alert-circle', 'size' => 24, 'stroke' => 2])
                        </span>

                        <h2 class="text-[28px] sm:text-[32px] font-extrabold leading-tight text-ink mb-3">
                            Perlu Perbaikan Berkas
                        </h2>

                        <p class="text-[16px] sm:text-[17px] leading-[1.75] text-muted mb-6">
                            Berkas pendaftaran Anda perlu diperbaiki sebelum dapat diproses lebih lanjut.
                        </p>

                        <div class="rounded-xl border border-gold/30 bg-gold/10 p-4 mb-6 text-bronze">
                            <p class="text-[14px] leading-[1.7]">
                                {{ $application->status_reason ?? 'Tidak ada catatan tambahan dari admin.' }}
                            </p>
                        </div>

                        <p class="text-[14px] leading-[1.7] text-muted mb-8">
                            Silakan perbaiki berkas sesuai catatan di atas dan hubungi admin Bimbel QUALIFY melalui WhatsApp.
                        </p>

                        <a href="{{ route('pendaftaran.edit-documents', $application->registration_number) }}"
                           class="flex items-center justify-center gap-2 bg-gold hover:bg-[#ecab20] text-espresso font-bold text-[15px] px-6 py-3.5 rounded-xl transition-colors w-full sm:w-auto mx-auto mb-4">
                            @include('partials.icon', ['name' => 'upload', 'size' => 16, 'class' => 'h-4 w-4'])
                            Perbaiki Berkas
                        </a>

                    @elseif ($isDiterima)
                        <span class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-gold/10 text-bronze mb-6">
                            @include('partials.icon', ['name' => 'check-circle', 'size' => 24, 'stroke' => 2])
                        </span>

                        <h2 class="text-[28px] sm:text-[32px] font-extrabold leading-tight text-ink mb-3">
                            Pendaftaran Disetujui
                        </h2>

                        @if ($application->payment_status === 'lunas')
                            <p class="text-[16px] sm:text-[17px] leading-[1.75] text-muted mb-6">
                                Selamat, pendaftaran Anda telah disetujui dan pembayaran sudah lunas.
                            </p>

                            <a href="{{ route('pendaftaran.buatAkun', $application->registration_number) }}"
                               class="flex items-center justify-center gap-2 bg-espresso hover:bg-[#3a2515] text-paper font-bold text-[15px] px-6 py-3.5 rounded-xl transition-colors mx-auto mb-4">
                                @include('partials.icon', ['name' => 'user-check', 'size' => 16, 'class' => 'h-4 w-4'])
                                Buat Akun Anak
                            </a>
                        @else
                            <p class="text-[16px] sm:text-[17px] leading-[1.75] text-muted mb-6">
                                Pendaftaran Anda telah disetujui admin. Silakan segera melakukan pembayaran agar akun dapat dibuat.
                            </p>

                            <a href="{{ route('pendaftaran.bayar', $application->registration_number) }}"
                               class="flex items-center justify-center gap-2 bg-gold hover:bg-[#ecab20] text-espresso font-bold text-[15px] px-6 py-3.5 rounded-xl transition-colors mx-auto mb-4">
                                Bayar Sekarang
                            </a>
                        @endif

                    @else
                        <span class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-sand text-ink mb-6 animate-pulse">
                            @include('partials.icon', ['name' => 'loader', 'size' => 24, 'stroke' => 2])
                        </span>

                        <h2 class="text-[28px] sm:text-[32px] font-extrabold leading-tight text-ink mb-3">
                            Sedang Direview Admin
                        </h2>

                        <p class="text-[16px] sm:text-[17px] leading-[1.75] text-muted mb-8">
                            Pendaftaran Anda masih dalam tahap verifikasi oleh admin. Admin akan menghubungi Anda lewat WhatsApp dalam 1×24 jam kerja untuk verifikasi kuota kelas.
                        </p>
                    @endif

                    <div class="mt-10 pt-8 border-t border-line/60 flex flex-col sm:flex-row sm:items-center justify-center gap-3 sm:gap-8">
                        <a href="{{ route('cek.status') }}"
                           class="inline-flex items-center gap-1.5 text-[14px] text-muted hover:text-ink transition-colors">
                            Cek Lagi
                        </a>

                        <a href="{{ url('/') }}"
                           class="inline-flex items-center gap-1.5 text-[14px] font-semibold text-espresso hover:text-[#3a2515] transition-colors">
                            Kembali ke Beranda
                            @include('partials.icon', ['name' => 'arrow-right', 'size' => 14, 'class' => 'h-3.5 w-3.5'])
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
