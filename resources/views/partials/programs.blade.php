<section id="program-akademik" class="bg-cream border-t border-line/60 py-20 lg:py-28">
    <div class="mx-auto max-w-[1400px] px-6 lg:px-12">
        <div class="max-w-[760px]">
            <p class="text-[11.5px] font-bold uppercase tracking-[0.14em] text-bronze">
                Jenjang Akademik Lengkap
            </p>
            <h2 class="mt-4 text-[28px] lg:text-[34px] font-extrabold leading-[1.2] tracking-[-0.015em] text-ink">
                Program Belajar Unggulan Qualify
            </h2>
            <p class="mt-5 text-[16px] leading-[1.75] text-muted">
                Tersedia kelas intensif reguler, semi-privat (maksimal 6 siswa), dan privat 1-on-1
                dengan target kurikulum presisi.
            </p>
        </div>

        <div class="mt-14 grid gap-6 lg:grid-cols-3">
            {{-- 1. Sekolah Dasar --}}
            <article class="flex flex-col overflow-hidden rounded-[24px] border border-line/60 bg-paper shadow-[0_10px_30px_-22px_rgba(42,26,14,0.35)]">
                <div class="flex-1 p-7">
                    <div class="flex items-center justify-between gap-3">
                        <span class="bg-sandgold px-3 py-1.5 rounded-md font-bold text-[12px] text-[#7d5d12]">
                            Tingkat Sekolah Dasar
                        </span>
                        <span class="whitespace-nowrap font-semibold text-[12.5px] text-muted">
                            Kls 4, 5, &amp; 6
                        </span>
                    </div>

                    <h3 class="mt-6 text-[22px] font-bold uppercase leading-[1.3] text-ink">
                        Sekolah Dasar (SD)
                    </h3>
                    <p class="mt-4 text-[14.5px] leading-[1.7] text-muted">
                        Membangun fondasi logika matematika, literasi sains kontekstual, dan bimbingan
                        tematik aktif agar anak mencintai proses belajar.
                    </p>

                    <ul class="mt-6 space-y-4">
                        <li class="flex gap-3 text-[14px] leading-[1.6] text-ink/85">
                            @include('partials.icon', ['name' => 'check-circle', 'size' => 17, 'class' => 'mt-0.5 shrink-0 text-bronze'])
                            <span>Fokus: Matematika Heuristik, IPA Eksperimen, &amp; Bahasa Indonesia</span>
                        </li>
                        <li class="flex gap-3 text-[14px] leading-[1.6] text-ink/85">
                            @include('partials.icon', ['name' => 'check-circle', 'size' => 17, 'class' => 'mt-0.5 shrink-0 text-bronze'])
                            <span>Klinik PR Harian &amp; Pendampingan Ujian Akhir Semester</span>
                        </li>
                        <li class="flex gap-3 text-[14px] leading-[1.6] text-ink/85">
                            @include('partials.icon', ['name' => 'check-circle', 'size' => 17, 'class' => 'mt-0.5 shrink-0 text-bronze'])
                            <span>Laporan Perkembangan Karakter &amp; Akademik Bulanan</span>
                        </li>
                    </ul>
                </div>

                <div class="mt-auto border-t border-line/70 bg-shell px-7 py-6">
                    <div class="flex items-center justify-between gap-3">
                        <span class="font-semibold text-[12.5px] text-muted">Mulai dari</span>
                        <span class="font-bold text-[12.5px] text-bronze">Cicilan 0%</span>
                    </div>
                    <p class="mt-2 flex items-baseline gap-1.5">
                        <span class="font-extrabold text-[30px] tracking-[-0.02em] text-ink">Rp 650.000</span>
                        <span class="font-medium text-[13.5px] text-muted">/bulan</span>
                    </p>
                    <a
                        href="{{ route('registrasi', ['paket' => 'sd']) }}"
                        class="mt-5 flex w-full items-center justify-center bg-sand px-6 py-3.5 rounded-xl font-bold text-[15px] text-ink transition-colors hover:bg-line"
                    >
                        Pilih Paket SD
                    </a>
                </div>
            </article>

            {{-- 2. Sekolah Menengah Pertama --}}
            <article class="flex flex-col overflow-hidden rounded-[24px] border border-line/60 bg-paper shadow-[0_10px_30px_-22px_rgba(42,26,14,0.35)]">
                <div class="flex-1 p-7">
                    <div class="flex items-center justify-between gap-3">
                        <span class="bg-sand px-3 py-1.5 rounded-md font-bold text-[12px] text-ink/75">
                            Tingkat Sekolah Menengah Pertama
                        </span>
                        <span class="whitespace-nowrap font-semibold text-[12.5px] text-muted">
                            Kls 7, 8, &amp; 9
                        </span>
                    </div>

                    <h3 class="mt-6 text-[22px] font-bold uppercase leading-[1.3] text-ink">
                        Sekolah Menengah Pertama (SMP)
                    </h3>
                    <p class="mt-4 text-[14.5px] leading-[1.7] text-muted">
                        Persiapan matang menghadapi Asesmen Standarisasi Pendidikan Daerah (ASPD),
                        seleksi SMA Favorit, serta bimbingan intensif olimpiade OSN.
                    </p>

                    <ul class="mt-6 space-y-4">
                        <li class="flex gap-3 text-[14px] leading-[1.6] text-ink/85">
                            @include('partials.icon', ['name' => 'check-circle', 'size' => 17, 'class' => 'mt-0.5 shrink-0 text-bronze'])
                            <span>Fokus: Matematika Lanjut, IPA Terpadu (Fisika-Biologi), &amp; Bahasa Inggris</span>
                        </li>
                        <li class="flex gap-3 text-[14px] leading-[1.6] text-ink/85">
                            @include('partials.icon', ['name' => 'check-circle', 'size' => 17, 'class' => 'mt-0.5 shrink-0 text-bronze'])
                            <span>Tryout Berbasis CBT mirip Asesmen Nasional per 2 Pekan</span>
                        </li>
                        <li class="flex gap-3 text-[14px] leading-[1.6] text-ink/85">
                            @include('partials.icon', ['name' => 'check-circle', 'size' => 17, 'class' => 'mt-0.5 shrink-0 text-bronze'])
                            <span>Konsultasi Pemilihan Peminatan SMA &amp; Portofolio Prestasi</span>
                        </li>
                    </ul>
                </div>

                <div class="mt-auto border-t border-line/70 bg-shell px-7 py-6">
                    <div class="flex items-center justify-between gap-3">
                        <span class="font-semibold text-[12.5px] text-muted">Mulai dari</span>
                        <span class="bg-sand px-3 py-1.5 rounded-md font-bold text-[12px] text-ink/75">
                            Tersedia Semi-Privat
                        </span>
                    </div>
                    <p class="mt-2 flex items-baseline gap-1.5">
                        <span class="font-extrabold text-[30px] tracking-[-0.02em] text-ink">Rp 850.000</span>
                        <span class="font-medium text-[13.5px] text-muted">/bulan</span>
                    </p>
                    <a
                        href="{{ route('registrasi', ['paket' => 'smp']) }}"
                        class="mt-5 flex w-full items-center justify-center bg-sand px-6 py-3.5 rounded-xl font-bold text-[15px] text-ink transition-colors hover:bg-line"
                    >
                        Pilih Paket SMP
                    </a>
                </div>
            </article>

            {{-- 3. Sekolah Menengah Atas — paket unggulan --}}
            <article class="flex flex-col overflow-hidden rounded-[24px] border border-gold/60 bg-paper shadow-[0_18px_44px_-24px_rgba(245,183,46,0.55)]">
                <div class="flex-1 p-7">
                    <div class="flex items-center justify-between gap-3">
                        <span class="inline-flex items-center gap-1.5 bg-gold px-3 py-1.5 rounded-md font-bold text-[12px] text-espresso">
                            @include('partials.icon', ['name' => 'star', 'size' => 13, 'stroke' => 2])
                            Paling Diminati
                        </span>
                        <span class="whitespace-nowrap font-semibold text-[12.5px] text-muted">
                            Kls 10, 11, 12 &amp; Alumni
                        </span>
                    </div>

                    <h3 class="mt-6 text-[22px] font-bold uppercase leading-[1.3] text-ink">
                        Sekolah Menengah Akhir (SMA)
                    </h3>
                    <p class="mt-4 text-[14.5px] leading-[1.7] text-muted">
                        Program akselerasi penalaran umum, literasi skolastik, serta pembedahan 10,000+
                        bank soal UTBK &amp; Ujian Mandiri PTN.
                    </p>

                    <ul class="mt-6 space-y-4">
                        <li class="flex gap-3 text-[14px] leading-[1.6] text-ink/85">
                            @include('partials.icon', ['name' => 'check-circle', 'size' => 17, 'class' => 'mt-0.5 shrink-0 text-bronze'])
                            <span>Drilling Soal Penalaran Matematika, Skolastik, Literasi B. Inggris</span>
                        </li>
                        <li class="flex gap-3 text-[14px] leading-[1.6] text-ink/85">
                            @include('partials.icon', ['name' => 'check-circle', 'size' => 17, 'class' => 'mt-0.5 shrink-0 text-bronze'])
                            <span>Simulasi Tryout Nasional Sistem IRT (Item Response Theory)</span>
                        </li>
                        <li class="flex gap-3 text-[14px] leading-[1.6] text-ink/85">
                            @include('partials.icon', ['name' => 'check-circle', 'size' => 17, 'class' => 'mt-0.5 shrink-0 text-bronze'])
                            <span>Konsultasi Rasionalisasi Jurusan oleh Master Psikologi Pendidikan</span>
                        </li>
                    </ul>
                </div>

                <div class="mt-auto border-t border-line/70 bg-shell px-7 py-6">
                    <div class="flex items-center justify-between gap-3">
                        <span class="font-semibold text-[12.5px] text-muted">Mulai dari</span>
                        <span class="bg-espresso px-3 py-1.5 rounded-md font-bold text-[12px] text-[#F7E3B6]">
                            Garansi Lulus
                        </span>
                    </div>
                    <p class="mt-2 flex items-baseline gap-1.5">
                        <span class="font-extrabold text-[30px] tracking-[-0.02em] text-ink">Rp 1.150.000</span>
                        <span class="font-medium text-[13.5px] text-muted">/bulan</span>
                    </p>
                    <a
                        href="{{ route('registrasi', ['paket' => 'sma']) }}"
                        class="mt-5 flex w-full items-center justify-center gap-2 bg-gold px-6 py-3.5 rounded-xl font-bold text-[15px] text-espresso transition-colors hover:bg-[#ecab20]"
                    >
                        Daftar Program SMA Sekarang
                        @include('partials.icon', ['name' => 'arrow-right', 'size' => 17])
                    </a>
                </div>
            </article>
        </div>
    </div>
</section>
