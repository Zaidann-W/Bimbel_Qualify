{{-- Formulir testimoni publik, ditempatkan tepat setelah bagian Informasi Kelulusan. --}}
<section id="tulis-testimoni" class="bg-cream border-t border-line/60 py-20 lg:py-28">
    <div class="mx-auto max-w-[1400px] px-6 lg:px-12">
        <div class="mx-auto max-w-[780px] text-center">
            <p class="text-[11.5px] font-bold uppercase tracking-[0.14em] text-bronze">
                Bagikan Pengalamanmu
            </p>
            <h2 class="mt-4 text-[30px] sm:text-[34px] lg:text-[38px] font-extrabold leading-[1.2] tracking-[-0.015em] text-ink">
                Tulis Testimoni Tentang Bimbel QUALIFY
            </h2>
            <p class="mt-5 text-[16px] leading-[1.75] text-muted">
                Ceritakan pengalaman belajar, pendampingan tentor, atau pencapaianmu bersama
                QUALIFY untuk menginspirasi siswa dan orang tua lainnya.
            </p>
        </div>

        @if (session('testimoni_terkirim'))
            {{-- Konfirmasi pengganti formulir setelah testimoni terkirim --}}
            <div
                class="mx-auto mt-12 max-w-[860px] rounded-[24px] border border-line/60 bg-paper px-7 py-12 text-center shadow-[0_18px_44px_-30px_rgba(42,26,14,0.45)]"
                role="status"
                aria-live="polite"
            >
                <span class="mx-auto inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-gold text-espresso">
                    @include('partials.icon', ['name' => 'check-circle', 'size' => 26, 'stroke' => 1.9])
                </span>
                <h3 class="mt-6 text-[24px] font-extrabold leading-tight text-ink">Testimoni Terkirim</h3>
                <p class="mx-auto mt-4 max-w-[560px] text-[15.5px] leading-[1.75] text-muted">
                    {{ session('testimoni_terkirim') }}
                </p>
                <a
                    href="{{ route('home') }}#tulis-testimoni"
                    class="mt-8 inline-flex items-center rounded-xl bg-sand px-6 py-3.5 text-[15px] font-bold text-ink transition-colors hover:bg-line"
                >
                    Tulis Testimoni Lain
                </a>
            </div>
        @else
            <form
                id="form-tulis-testimoni"
                action="{{ route('testimoni.simpan') }}"
                method="POST"
                class="mt-12 rounded-[24px] border border-line/60 bg-paper p-6 sm:p-8 lg:p-11 shadow-[0_18px_44px_-30px_rgba(42,26,14,0.45)]"
            >
                @csrf
                {{-- Honeypot anti-spam: bot akan mengisi field ini, manusia akan melewatinya --}}
                <input type="text" name="anti_spam_honeypot" class="hidden" autocomplete="off" tabindex="-1">

                <div class="grid gap-10 lg:grid-cols-[minmax(0,340px)_minmax(0,1fr)] lg:gap-0 xl:grid-cols-[minmax(0,440px)_minmax(0,1fr)]">
                    {{-- Rel kiri: penilaian dan peran penulis --}}
                    <div class="lg:pr-10 xl:pr-14">
                        <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-2">
                            <span class="text-[12.5px] font-bold uppercase tracking-[0.1em] text-ink">
                                Tingkat Kepuasan
                            </span>
                            <span
                                id="testimoni-lencana-nilai"
                                class="rounded-full bg-sandgold px-3.5 py-1.5 text-[12.5px] font-bold text-bronze"
                            >
                                Pilih 1–5 bintang
                            </span>
                        </div>

                        <fieldset class="mt-4">
                            <legend class="sr-only">Tingkat kepuasan, rentang 1 sampai 5</legend>
                            <div class="-ml-1 flex items-center gap-1" data-grup-bintang>
                                @for ($nilai = 1; $nilai <= 5; $nilai++)
                                    <label class="cursor-pointer">
                                        <input
                                            type="radio"
                                            name="rating"
                                            value="{{ $nilai }}"
                                            class="peer sr-only"
                                            @checked((int) old('rating') === $nilai)
                                        >
                                        <span
                                            class="block rounded-lg p-1 peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-bronze"
                                            data-bintang="{{ $nilai }}"
                                        >
                                            @include('partials.icon', [
                                                'name' => 'star',
                                                'size' => 30,
                                                'stroke' => 1.6,
                                                'fill' => old('rating') >= $nilai ? 'currentColor' : 'none',
                                                'class' => 'shrink-0 transition-colors ' . (old('rating') >= $nilai ? 'text-gold' : 'text-bark-200'),
                                            ])
                                        </span>
                                    </label>
                                @endfor
                            </div>
                            @error('rating', 'testimoni')
                                <p class="mt-2 text-[12.5px] font-medium text-ember-700" role="alert">{{ $message }}</p>
                            @enderror
                        </fieldset>

                        <fieldset class="mt-8">
                            <legend class="text-[12.5px] font-bold uppercase tracking-[0.1em] text-ink">
                                Peran / Status Penulis
                            </legend>
                            <div class="mt-4 flex flex-wrap gap-2.5">
                                @foreach (\App\Models\Testimonial::PERAN as $peran)
                                    <label class="cursor-pointer">
                                        <input
                                            type="radio"
                                            name="peran"
                                            value="{{ $peran }}"
                                            class="peer sr-only"
                                            @checked(old('peran') === $peran)
                                        >
                                        <span class="inline-flex rounded-full border border-line/70 bg-shell px-4 py-2.5 text-[13.5px] font-semibold text-ink transition-colors peer-checked:border-espresso peer-checked:bg-espresso peer-checked:text-white peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-bronze">
                                            {{ $peran }}
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                            @error('peran', 'testimoni')
                                <p class="mt-2 text-[12.5px] font-medium text-ember-700" role="alert">{{ $message }}</p>
                            @enderror
                        </fieldset>
                    </div>

                    {{-- Kolom kanan: identitas, program, dan cerita --}}
                    <div class="min-w-0 lg:border-l lg:border-line/70 lg:pl-10 xl:pl-14">
                        <div class="grid gap-5 xl:grid-cols-2">
                            <div>
                                <label for="testimoni-nama" class="block text-[13.5px] font-bold text-ink">
                                    Nama Lengkap <span class="text-bronze" aria-hidden="true">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="testimoni-nama"
                                    name="nama"
                                    value="{{ old('nama') }}"
                                    required
                                    maxlength="100"
                                    autocomplete="name"
                                    placeholder="Contoh: Nadira Putri"
                                    class="mt-2 w-full rounded-xl border border-line bg-shell px-4 py-3.5 text-[15px] text-ink placeholder:text-muted/55 transition-colors focus:border-gold focus:bg-paper focus:outline-none focus:ring-4 focus:ring-gold/20"
                                >
                                @error('nama', 'testimoni')
                                    <p class="mt-1.5 text-[12.5px] font-medium text-ember-700" role="alert">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="testimoni-pencapaian" class="block text-[13.5px] font-bold text-ink">
                                    Pencapaian / Asal Sekolah <span class="text-bronze" aria-hidden="true">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="testimoni-pencapaian"
                                    name="pencapaian"
                                    value="{{ old('pencapaian') }}"
                                    required
                                    maxlength="200"
                                    placeholder="Contoh: Lolos Kedokteran UGM / SMAN 3"
                                    class="mt-2 w-full rounded-xl border border-line bg-shell px-4 py-3.5 text-[15px] text-ink placeholder:text-muted/55 transition-colors focus:border-gold focus:bg-paper focus:outline-none focus:ring-4 focus:ring-gold/20"
                                >
                                @error('pencapaian', 'testimoni')
                                    <p class="mt-1.5 text-[12.5px] font-medium text-ember-700" role="alert">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-5">
                            <label for="testimoni-program" class="block text-[13.5px] font-bold text-ink">
                                Program yang Dikuti
                            </label>
                            <div class="relative mt-2">
                                <select
                                    id="testimoni-program"
                                    name="program"
                                    required
                                    class="w-full appearance-none rounded-xl border border-line bg-shell px-4 py-3.5 pr-11 text-[15px] text-ink transition-colors focus:border-gold focus:bg-paper focus:outline-none focus:ring-4 focus:ring-gold/20"
                                >
                                    <option value="" @selected(! old('program')) disabled>Pilih program yang diikuti</option>
                                    @foreach (\App\Models\Testimonial::PROGRAM as $program)
                                        <option value="{{ $program }}" @selected(old('program') === $program)>
                                            {{ $program }}
                                        </option>
                                    @endforeach
                                </select>
                                <span class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-ink/45" aria-hidden="true">
                                    @include('partials.icon', ['name' => 'chevron-down', 'size' => 18])
                                </span>
                            </div>
                            @error('program', 'testimoni')
                                <p class="mt-1.5 text-[12.5px] font-medium text-ember-700" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mt-5">
                            <label for="testimoni-kutipan" class="block text-[13.5px] font-bold text-ink">
                                Cerita / Testimoni Kamu <span class="text-bronze" aria-hidden="true">*</span>
                            </label>
                            <textarea
                                id="testimoni-kutipan"
                                name="kutipan"
                                rows="4"
                                required
                                minlength="15"
                                maxlength="1000"
                                placeholder="Ceritakan bagaimana tentor atau metode penalaran konseptual QUALIFY membantumu memahami materi dan meraih target..."
                                class="mt-2 w-full resize-y rounded-xl border border-line bg-shell px-4 py-3.5 text-[15px] leading-[1.7] text-ink placeholder:text-muted/55 transition-colors focus:border-gold focus:bg-paper focus:outline-none focus:ring-4 focus:ring-gold/20"
                            >{{ old('kutipan') }}</textarea>
                            @error('kutipan', 'testimoni')
                                <p class="mt-1.5 text-[12.5px] font-medium text-ember-700" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <button
                            type="submit"
                            class="mt-7 inline-flex items-center gap-2.5 rounded-xl bg-gold px-7 py-3.5 text-[15.5px] font-bold text-espresso transition-colors hover:bg-[#ecab20]"
                        >
                            Kirim Testimoni
                            @include('partials.icon', ['name' => 'arrow-right', 'size' => 18, 'stroke' => 2])
                        </button>
                    </div>
                </div>
            </form>
        @endif
    </div>
</section>

@push('scripts')
    <script>
        (function () {
            var formulir = document.getElementById('form-tulis-testimoni');
            var grup = formulir ? formulir.querySelector('[data-grup-bintang]') : null;
            var lencana = document.getElementById('testimoni-lencana-nilai');

            if (!formulir || !grup || !lencana) {
                return;
            }

            var labelNilai = {
                1: 'Belum Puas',
                2: 'Kurang Puas',
                3: 'Cukup Puas',
                4: 'Puas',
                5: 'Sangat Puas'
            };

            var bintang = Array.prototype.slice.call(grup.querySelectorAll('[data-bintang]'));

            function nilaiTerpilih() {
                var dicentang = formulir.querySelector('input[name="rating"]:checked');

                return dicentang ? Number(dicentang.value) : 0;
            }

            function warnai(nilai) {
                bintang.forEach(function (slot) {
                    var ikon = slot.querySelector('svg');
                    var terisi = Number(slot.dataset.bintang) <= nilai;

                    ikon.classList.toggle('text-gold', terisi);
                    ikon.classList.toggle('text-bark-200', !terisi);
                    ikon.setAttribute('fill', terisi ? 'currentColor' : 'none');
                });

                lencana.textContent = nilai > 0
                    ? nilai.toFixed(1) + ' / 5 — ' + labelNilai[nilai]
                    : 'Pilih 1–5 bintang';
            }

            formulir.querySelectorAll('input[name="rating"]').forEach(function (radio) {
                radio.addEventListener('change', function () {
                    warnai(Number(radio.value));
                });
            });

            // Pratinjau saat kursor melewati bintang, kembali ke nilai terpilih saat kursor pergi.
            grup.addEventListener('mouseover', function (event) {
                var slot = event.target.closest('[data-bintang]');

                if (slot) {
                    warnai(Number(slot.dataset.bintang));
                }
            });

            grup.addEventListener('mouseleave', function () {
                warnai(nilaiTerpilih());
            });

            warnai(nilaiTerpilih());
        })();
    </script>
@endpush
