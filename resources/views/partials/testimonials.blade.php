<section id="testimoni" class="bg-cream py-20 lg:py-28">
    <div class="mx-auto max-w-[1400px] px-6 lg:px-12">
        <div class="max-w-[780px] mx-auto text-center">
            <p class="text-[11.5px] font-bold uppercase tracking-[0.14em] text-bronze">
                Kisah Inspiratif
            </p>
            <h2 class="mt-4 text-[28px] lg:text-[34px] font-extrabold leading-[1.2] tracking-[-0.015em] text-ink">
                Apa Kata Siswa dan Orang Tua?
            </h2>
            <p class="mt-5 text-[16px] leading-[1.75] text-muted">
                Dedikasi kami tercermin dari kepuasan dan pencapaian keluarga besar Bimbel QUALIFY.
            </p>
        </div>

        <div class="mt-14 grid md:grid-cols-3 gap-6">
            @forelse ($testimoni ?? collect() as $item)
                <figure class="bg-paper border border-line/60 rounded-[24px] overflow-hidden flex flex-col shadow-[0_10px_30px_-22px_rgba(42,26,14,0.35)]">
                    <div class="p-7 flex-1">
                        <div class="flex gap-1 text-bronze" aria-label="Penilaian {{ $item->rating }} dari 5">
                            @for ($bintang = 1; $bintang <= 5; $bintang++)
                                @include('layouts.partials.icon', [
                                    'name' => 'star',
                                    'size' => 16,
                                    'stroke' => 1.6,
                                    'class' => $bintang <= (int) $item->rating ? 'text-gold' : 'text-bark-200',
                                    'fill' => $bintang <= (int) $item->rating ? 'currentColor' : 'none',
                                ])
                            @endfor
                        </div>
                        <blockquote class="mt-5 text-[15.5px] italic leading-[1.8] text-ink/85">
                            “{{ $item->kutipan }}”
                        </blockquote>
                    </div>
                    <figcaption class="bg-shell border-t border-line/70 px-7 py-5 flex items-center gap-4">
                        <span
                            class="grid h-11 w-11 place-items-center rounded-full {{ $item->avatar ?? 'bg-palegold text-espresso' }} text-[15px] font-extrabold text-espresso"
                            aria-hidden="true"
                        >
                            {{ $item->inisial ?? '??' }}
                        </span>
                        <div>
                            <p class="text-[17px] font-bold text-ink leading-tight">{{ $item->nama }}</p>
                            <p class="text-[13px] font-bold text-bronze mt-1">{{ $item->meta }}</p>
                            <p class="text-[13px] text-muted mt-0.5">{{ $item->peran }}</p>
                        </div>
                    </figcaption>
                </figure>
            @empty
                <p class="text-center text-muted">Belum ada testimoni yang tampil.</p>
            @endforelse
        </div>
    </div>
</section>
