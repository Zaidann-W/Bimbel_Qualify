@props(['item'])

@php
    $id = $item['id'] ?? null;
    $metaTampil = str_replace('&bull;', '•', $item['meta'] ?? '');
@endphp

<article data-testimoni
         data-id="{{ $id ?? '' }}"
         data-inisial="{{ $item['inisial'] ?? '' }}"
         data-avatar="{{ $item['avatar'] ?? 'bg-palegold text-espresso' }}"
         data-nama="{{ $item['nama'] ?? '' }}"
         data-meta="{{ $metaTampil }}"
         data-rating="{{ $item['rating'] ?? 5 }}"
         data-kutipan="{{ $item['kutipan'] ?? '' }}"
         data-kategori="{{ $item['kategori'] ?? 'Siswa Sukses' }}"
         data-tayang="{{ ! empty($item['tayang']) ? '1' : '0' }}"
         data-sunting="0"
         class="rounded-xl border border-line bg-shell p-4">
    <div class="flex flex-col gap-3.5 lg:flex-row lg:items-center lg:gap-5">
        <div class="flex min-w-0 flex-1 items-start gap-3">
            <span data-inisial-kartu
                  class="grid h-11 w-11 shrink-0 place-items-center rounded-full text-[13px] font-extrabold {{ $item['avatar'] ?? 'bg-palegold text-espresso' }}">{{ $item['inisial'] ?? '??' }}</span>

            <div class="min-w-0 flex-1">
                <div data-blok-tampilan>
                    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                        <p data-nama-tampil class="text-[13.5px] font-bold leading-snug text-ink">
                            {{ $item['nama'] !== '' ? $item['nama'] : 'Nama testimoni belum diisi' }}
                        </p>
                        <p data-meta-tampil class="text-[11.5px] font-semibold leading-snug text-bronze">{{ $metaTampil }}</p>
                        <span data-bintang class="flex items-center gap-0.5" role="img"
                              aria-label="Rating {{ $item['rating'] ?? 5 }} dari 5">
                            @for ($bintang = 1; $bintang <= 5; $bintang++)
                                @include('layouts.partials.icon', [
                                    'name' => 'star',
                                    'class' => $bintang <= ($item['rating'] ?? 5) ? 'h-3.5 w-3.5 text-gold' : 'h-3.5 w-3.5 text-bark-200',
                                ])
                            @endfor
                        </span>
                    </div>

                    <blockquote data-kutipan-tampil class="mt-2 text-[13px] italic leading-relaxed text-bark-700">
                        @if (! empty($item['kutipan']))
                            &ldquo;{{ $item['kutipan'] }}&rdquo;
                        @else
                            Kutipan testimoni belum diisi.
                        @endif
                    </blockquote>
                </div>

                <div data-blok-sunting hidden class="mt-2.5 space-y-2.5">
                    <div class="grid gap-2.5 sm:grid-cols-2">
                        <input type="text" data-edit-nama maxlength="100" placeholder="Nama lengkap"
                               aria-label="Nama testimoni"
                               value="{{ $item['nama'] ?? '' }}"
                               class="w-full rounded-lg border border-line bg-white px-3 py-2 text-[13px] font-medium text-ink transition focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/40">
                        <input type="text" data-edit-meta maxlength="200" placeholder="Alumni 2024 &bull; Kampus"
                               aria-label="Keterangan testimoni"
                               value="{{ $metaTampil }}"
                               class="w-full rounded-lg border border-line bg-white px-3 py-2 text-[13px] font-medium text-ink transition focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/40">
                        <select data-edit-kategori aria-label="Kategori testimoni"
                                class="w-full rounded-lg border border-line bg-white px-3 py-2 text-[13px] font-medium text-ink transition focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/40">
                            @foreach (['Siswa Sukses', 'Wali Murid'] as $kategori)
                                <option value="{{ $kategori }}" @selected(($item['kategori'] ?? 'Siswa Sukses') === $kategori)>{{ $kategori }}</option>
                            @endforeach
                        </select>
                        <select data-edit-rating aria-label="Rating testimoni"
                                class="w-full rounded-lg border border-line bg-white px-3 py-2 text-[13px] font-medium text-ink transition focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/40">
                            @for ($bintang = 1; $bintang <= 5; $bintang++)
                                <option value="{{ $bintang }}" @selected((int) ($item['rating'] ?? 5) === $bintang)>{{ $bintang }} dari 5 bintang</option>
                            @endfor
                        </select>
                    </div>
                    <textarea data-edit-kutipan rows="3" maxlength="1000" placeholder="Kutipan testimoni"
                              aria-label="Kutipan testimoni"
                              class="w-full resize-y rounded-lg border border-line bg-white px-3 py-2 text-[13px] italic leading-relaxed text-bark-700 transition focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/40">{{ $item['kutipan'] ?? '' }}</textarea>
                </div>
            </div>
        </div>

        <div class="flex shrink-0 flex-wrap items-center gap-3 lg:justify-end">
            <label class="inline-flex cursor-pointer items-center gap-2.5">
                <span class="whitespace-nowrap text-[11.5px] font-semibold text-bark-500">Tayang</span>
                <input type="checkbox" data-tayang-switch @checked(! empty($item['tayang'])) class="peer sr-only">
                <span class="relative h-5 w-9 shrink-0 rounded-full bg-bark-200 transition-colors after:absolute after:left-0.5 after:top-0.5 after:h-4 after:w-4 after:rounded-full after:bg-white after:transition-transform after:content-[''] peer-checked:bg-gold peer-checked:after:translate-x-4 peer-focus-visible:ring-4 peer-focus-visible:ring-gold/40" aria-hidden="true"></span>
            </label>

            <button type="button" data-sunting aria-pressed="false" aria-label="Sunting testimoni"
                    class="grid h-8 w-8 place-items-center rounded-lg text-bark-500 transition hover:bg-bark-100 hover:text-espresso aria-pressed:bg-gold aria-pressed:text-espresso">
                <span data-ikon-sunting>@include('layouts.partials.icon', ['name' => 'pen-line', 'class' => 'h-4 w-4'])</span>
                <span data-ikon-selesai hidden>@include('layouts.partials.icon', ['name' => 'check', 'class' => 'h-4 w-4'])</span>
            </button>

            <button type="button" data-hapus aria-label="Hapus testimoni"
                    class="grid h-8 w-8 place-items-center rounded-lg text-ember-600 transition hover:bg-ember-50">
                @include('layouts.partials.icon', ['name' => 'trash', 'class' => 'h-4 w-4'])
            </button>
        </div>
    </div>
</article>
