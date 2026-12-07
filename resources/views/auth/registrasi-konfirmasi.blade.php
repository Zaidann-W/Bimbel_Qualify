@extends('layouts.main')

@section('title', 'Konfirmasi Pendaftaran — Bimbel QUALIFY')
@section('meta_description', 'Lihat status pendaftaran calon siswa baru Bimbel QUALIFY. Masukkan nomor registrasi untuk melihat detail.')

@section('content')
    <section class="relative overflow-hidden bg-cream py-24">
        <div class="relative mx-auto max-w-[600px] px-6 lg:px-12">
            <div class="max-w-[400px] mx-auto">

                <div class="bg-paper border border-line/60 rounded-[24px] p-8 sm:p-12 shadow-[0_10px_30px_-22px_rgba(42,26,14,0.35)]">
                    <div class="flex flex-wrap items-baseline gap-2 mb-6">
                        <span class="text-[13px] font-semibold text-muted uppercase tracking-wider">
                            Nomor Registrasi
                        </span>
                        <p class="text-[13px] font-extrabold text-gold tracking-wider leading-none">{{ $registration_number }}</p>
                    </div>

                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-gold text-espresso mb-6">
                        @include('partials.icon', ['name' => 'check-circle', 'size' => 32, 'stroke' => 1.9])
                    </span>

                    <h2 class="text-[28px] sm:text-[32px] font-extrabold leading-tight text-ink mb-4">
                        Pendaftaran Terkirim
                    </h2>

                    <p class="text-[16px] sm:text-[17px] leading-[1.75] text-muted mb-8">
                        @if ($application && in_array($application->status, ['ditolak', 'perlu_perbaikan'], true))
                            @if($application->status === 'ditolak')
                                Pendaftaran Anda ditolak.
                            @else
                                Pendaftaran Anda perlu perbaikan berkas.
                            @endif
                            Alasan dari admin:
                            <span class="font-semibold text-ink block mt-2">{{ $application->status_reason ?? 'Tidak ada catatan tambahan.' }}</span>
                            Silakan hubungi admin Bimbel QUALIFY melalui WhatsApp untuk info lebih lanjut.
                        @elseif ($application && $application->status === 'diterima')
                            Pendaftaran Anda telah disetujui admin.
                            @if($application->payment_status === 'lunas')
                                Silakan buat akun orang tua &amp; siswa untuk melanjutkan.
                            @else
                                Silakan segera melakukan pembayaran agar akun dapat dibuat.
                            @endif
                        @else
                            Terima kasih, <span class="font-bold text-ink">{{ $registration_number }}</span>.
                            Data pendaftaran sudah kami terima. Admin akan menghubungi lewat WhatsApp dalam 1×24 jam kerja
                            untuk verifikasi kuota kelas.
                        @endif
                    </p>

                    @if ($application && in_array($application->status, ['ditolak', 'perlu_perbaikan'], true))
                        @include('pendaftaran.partials.status-banner', ['application' => $application])
                    @endif

                    <div class="mt-8 pt-6 border-t border-line/60 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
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