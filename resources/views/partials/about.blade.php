<section id="tentang-kami" class="bg-shell py-20 lg:py-28">
    <div class="mx-auto max-w-[1400px] px-6 lg:px-12">
        <div class="grid lg:grid-cols-[minmax(0,0.67fr)_minmax(0,1fr)] gap-8 xl:gap-12 items-center">
            <div class="relative">
                <img
                    src="{{ asset('images/qualify-gedung.png') }}"
                    alt="Gedung Bimbel QUALIFY"
                    class="block h-auto w-full rounded-[28px]"
                    width="1200"
                    height="1600"
                    loading="lazy"
                >
            </div>

            <div>
                <p class="text-[11.5px] font-bold uppercase tracking-[0.14em] text-bronze">
                    Tentang Bimbel QUALIFY
                </p>
                <h2 class="mt-4 text-[28px] lg:text-[34px] font-extrabold leading-[1.2] tracking-[-0.015em] text-ink">
                    Membangun Masa Depan Gemilang Lewat Pemahaman Konsep yang Kokoh
                </h2>
                <p class="mt-5 text-[16px] leading-[1.75] text-muted">
                    Didirikan dengan komitmen kuat untuk memajukan pendidikan generasi muda,
                    <strong class="font-bold text-ink">Bimbel QUALIFY</strong> menjadi mitra belajar terpercaya bagi
                    ribuan siswa SD, SMP, dan SMA. Kami mengedepankan pendekatan bimbingan yang humanis, terukur, dan
                    berorientasi pada pencapaian nyata setiap individu.
                </p>
                <p class="mt-4 text-[16px] leading-[1.75] text-muted">
                    Dengan sistem pemantauan presensi terintegrasi serta laporan evaluasi berkala yang transparan,
                    orang tua dapat mengawasi perkembangan akademik putra-putrinya secara langsung dan berkesinambungan.
                </p>

                <div class="mt-7 grid grid-cols-1 gap-3.5 sm:grid-cols-[1.5fr_1fr_1fr]">
                    <div class="bg-paper border border-line/60 rounded-[20px] p-4 flex gap-3 items-start">
                        <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-sandgold text-espresso">
                            @include('partials.icon', ['name' => 'lightbulb', 'size' => 18])
                        </span>
                        <div class="min-w-0">
                            <h3 class="text-[14.5px] font-bold text-ink leading-snug">Bukan Sekadar Menghafal</h3>
                            <p class="mt-1.5 text-[12.5px] leading-[1.6] text-muted">
                                Kami menanamkan pemahaman konsep fondasi agar siswa mampu memecahkan tipe soal HOTS (Higher
                                Order Thinking Skills) dengan percaya diri.
                            </p>
                        </div>
                    </div>

                    <div class="bg-paper border border-line/60 rounded-[20px] p-4 flex flex-col justify-between">
                        <p class="text-[30px] font-extrabold leading-none tracking-[-0.02em] text-ink">12+</p>
                        <div class="mt-2.5">
                            <p class="text-[13.5px] font-bold text-ink leading-snug">Tahun Pengalaman</p>
                            <p class="mt-1 text-[12px] leading-[1.5] text-muted">Konsisten membimbing sejak 2009</p>
                        </div>
                    </div>

                    <div class="bg-paper border border-line/60 rounded-[20px] p-4 flex flex-col justify-between">
                        <p class="text-[30px] font-extrabold leading-none tracking-[-0.02em] text-ink">94.8%</p>
                        <div class="mt-2.5">
                            <p class="text-[13.5px] font-bold text-ink leading-snug">Target Tercapai</p>
                            <p class="mt-1 text-[12px] leading-[1.5] text-muted">Lolos PTN &amp; sekolah impian</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
