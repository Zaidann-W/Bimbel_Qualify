@extends('layouts.main')

@section('title', 'Cek Status Pendaftaran — Bimbel QUALIFY')
@section('meta_description', 'Lihat status pendaftaran calon siswa Bimbel QUALIFY dengan memasukkan nomor registrasi.')

@section('content')
    <section class="relative overflow-hidden bg-cream py-24">
        <div class="relative mx-auto max-w-[1400px] px-6 lg:px-12">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-[13px] text-muted mb-8">
                <a href="{{ url('/') }}" class="hover:text-ink transition-colors">Beranda</a>
                @include('partials.icon', ['name' => 'chevron-right', 'size' => 14, 'class' => 'shrink-0 text-ink/35'])
                <span class="font-semibold text-ink" aria-current="page">Cek Status Pendaftaran</span>
            </nav>

            <div class="max-w-[600px] mx-auto">
                <div class="bg-paper border border-line/60 rounded-[24px] p-8 sm:p-12 shadow-[0_10px_30px_-22px_rgba(42,26,14,0.35)]">
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-sand text-bronze mb-6">
                        @include('partials.icon', ['name' => 'eye', 'size' => 32, 'stroke' => 1.9])
                    </span>

                    <h2 class="text-[28px] sm:text-[32px] font-extrabold leading-tight text-ink mb-2">
                        Cek Status Pendaftaran
                    </h2>

                    <p class="text-[16px] sm:text-[17px] leading-[1.75] text-muted mb-10">
                        Masukkan nomor registrasi yang Anda terima setelah mendaftar untuk melihat perkembangan terbaru.
                    </p>

                    <form action="{{ route('cek.status.check') }}" method="POST" class="space-y-5">
                        @csrf

                        <div>
                            <label for="registration_number" class="block text-[13px] font-bold text-ink mb-2">
                                Nomor Registrasi
                            </label>
                            <input
                                type="text"
                                name="registration_number"
                                id="registration_number"
                                placeholder="Contoh: QLY-2026-0001"
                                value="{{ old('registration_number') }}"
                                class="block w-full rounded-lg border border-line bg-paper px-4 py-3 text-[15px] text-ink focus:ring-2 focus:ring-gold focus:border-gold outline-none"
                            >
                            @error('registration_number')
                                <p class="mt-1.5 text-[12px] text-ember-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="pt-2">
                            <button type="submit"
                                    class="w-full inline-flex items-center justify-center gap-2 bg-espresso hover:bg-[#3a2515] text-paper font-bold text-[15px] px-6 py-3.5 rounded-xl transition-colors">
                                @include('partials.icon', ['name' => 'arrow-right', 'size' => 16, 'class' => 'h-4 w-4'])
                                Cek Status
                            </button>
                        </div>
                    </form>

                    <div class="mt-10 pt-8 border-t border-line/60">
                        <p class="text-[13px] text-muted mb-3">
                            Belum punya nomor registrasi?
                        </p>
                        <a href="{{ route('registrasi') }}"
                           class="inline-flex items-center gap-1.5 text-[14px] font-semibold text-gold hover:text-bronze transition-colors">
                            Daftar Sekarang
                            @include('partials.icon', ['name' => 'arrow-right', 'size' => 14, 'class' => 'h-3.5 w-3.5'])
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
