@extends('layouts.admin')

@section('title', 'Pengaturan Website')

@section('content')
<form id="pengaturan-website" data-pengaturan novalidate
      action="{{ route('admin.pengaturanWebsite.update') }}" method="POST" enctype="multipart/form-data">
    @csrf

    {{-- Kepala halaman --}}
    <section class="bg-white px-4 pb-5 pt-5 sm:px-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div class="max-w-2xl">
                <h1 class="text-[28px] font-extrabold leading-[1.12] tracking-tight text-ink sm:text-[32px]">
                    Pengaturan Website Publik
                </h1>
                <p class="mt-2.5 max-w-xl text-[13.5px] leading-relaxed text-muted">
                    Kelola identitas bimbel, kontak resmi cabang, informasi kelulusan siswa, dan testimoni yang tampil pada landing page pengunjung.
                </p>
            </div>

            <button type="submit" data-simpan
                    class="inline-flex shrink-0 items-center gap-2 rounded-lg bg-gold px-4 py-2.5 text-[13px] font-bold text-espresso shadow-[0_1px_2px_rgba(20,20,20,0.08)] transition hover:bg-palegold disabled:cursor-wait disabled:opacity-70">
                @include('layouts.partials.icon', ['name' => 'save', 'class' => 'h-4 w-4'])
                <span data-simpan-label>Simpan Semua Perubahan</span>
            </button>
        </div>
    </section>

    <div class="space-y-5 px-4 py-5 sm:px-6">

        {{-- Bagian 01 — identitas & kontak --}}
        <section class="overflow-hidden rounded-2xl border border-line bg-white shadow-[0_1px_3px_rgba(20,20,20,0.05)]">
            <div class="flex flex-wrap items-start justify-between gap-3 px-5 pb-3 pt-4">
                <div class="flex items-start gap-3">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-espresso text-gold">
                        @include('layouts.partials.icon', ['name' => 'building', 'class' => 'h-5 w-5'])
                    </span>
                    <div class="min-w-0">
                        <h2 class="text-[16px] font-extrabold leading-snug tracking-tight text-ink">Identitas &amp; Kontak Resmi Bimbel</h2>
                        <p class="mt-1 max-w-md text-[12px] leading-relaxed text-muted">Pengaturan informasi utama yang tampil di beranda, header, dan footer.</p>
                    </div>
                </div>
                <span class="shrink-0 whitespace-nowrap rounded-md border border-line bg-shell px-2.5 py-1.5 text-[10.5px] font-bold text-bark-500">Bagian 01</span>
            </div>

            <div class="px-5 pb-5 pt-2">
                <div class="grid gap-x-6 gap-y-5 sm:grid-cols-2">
                    @foreach ($identitas as $field)
                        <div @class(['sm:col-span-2' => $field['penuh']])>
                            <div class="flex flex-wrap items-center justify-between gap-x-3 gap-y-1">
                                <label for="{{ $field['id'] }}" class="flex items-center gap-1.5 text-[12.5px] font-bold leading-snug text-ink">
                                    @if ($field['ikon'])
                                        @include('layouts.partials.icon', ['name' => $field['ikon'], 'class' => 'h-4 w-4 text-bark-500'])
                                    @endif
                                    {{ $field['label'] }}
                                </label>
                                @if ($field['verifikasi'])
                                    <span class="inline-flex items-center gap-1 whitespace-nowrap text-[10.5px] font-bold text-bronze">
                                        @include('layouts.partials.icon', ['name' => 'check-circle', 'class' => 'h-3.5 w-3.5 text-gold'])
                                        Terverifikasi
                                    </span>
                                @endif
                            </div>

                            <div class="relative mt-2">
                                @if ($field['tipe'] === 'textarea')
                                    <textarea id="{{ $field['id'] }}" name="{{ $field['id'] }}" rows="3" data-field
                                              class="min-h-[86px] w-full resize-y rounded-lg border border-line bg-white px-3.5 py-2.5 text-[13.5px] font-medium leading-relaxed text-ink transition focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/40">{{ old($field['id'], $field['nilai']) }}</textarea>
                                @else
                                    <input id="{{ $field['id'] }}" name="{{ $field['id'] }}" type="{{ $field['tipe'] }}"
                                           value="{{ old($field['id'], $field['nilai']) }}" @readonly($field['terkunci']) data-field
                                           @class([
                                               'w-full rounded-lg border border-line px-3.5 py-2.5 pr-10 text-[13.5px] font-medium text-ink transition focus:outline-none focus:ring-2 focus:ring-gold/40',
                                               'bg-sand text-bark-600 cursor-not-allowed' => $field['terkunci'],
                                               'bg-white hover:bg-bark-50 focus:border-gold' => ! $field['terkunci'],
                                           ])>
                                    @if ($field['terkunci'])
                                        @include('layouts.partials.icon', ['name' => 'lock', 'class' => 'pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-bark-400'])
                                    @endif
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Bagian 02 — foto & media --}}
        <section class="overflow-hidden rounded-2xl border border-line bg-white shadow-[0_1px_3px_rgba(20,20,20,0.05)]">
            <div class="flex flex-wrap items-start justify-between gap-3 px-5 pb-3 pt-4">
                <div class="flex items-start gap-3">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-gold text-espresso">
                        @include('layouts.partials.icon', ['name' => 'image', 'class' => 'h-5 w-5'])
                    </span>
                    <div class="min-w-0">
                        <h2 class="text-[16px] font-extrabold leading-snug tracking-tight text-ink">Foto &amp; Media Landing Page</h2>
                        <p class="mt-1 max-w-md text-[12px] leading-relaxed text-muted">Kelola foto utama yang ditampilkan pada website publik.</p>
                    </div>
                </div>
                <span class="shrink-0 whitespace-nowrap rounded-md border border-line bg-shell px-2.5 py-1.5 text-[10.5px] font-bold text-bark-500">Bagian 02</span>
            </div>

            <div class="px-5 pb-5 pt-2">
                <div class="grid gap-4 sm:grid-cols-3">
                    @foreach ($foto as $slot)
                        @php
                            $src = str_starts_with($slot['nilai'], 'http') ? $slot['nilai'] : asset('storage/'.$slot['nilai']);
                        @endphp
                        <div data-foto-kartu class="overflow-hidden rounded-xl border border-line bg-white">
                            <div class="relative">
                                <img data-foto-preview src="{{ $src }}" alt="{{ $slot['judul'] }}" loading="lazy"
                                     class="h-36 w-full object-cover">
                                <span class="absolute left-2 top-2 rounded-md bg-espresso/85 px-2 py-1 text-[10px] font-bold text-white">
                                    {{ $slot['chip'] }}
                                </span>
                            </div>
                            <div class="p-3.5">
                                <p class="text-[13.5px] font-bold leading-snug text-ink">{{ $slot['judul'] }}</p>
                                <p class="mt-1.5 text-[12px] leading-relaxed text-muted">{{ $slot['deskripsi'] }}</p>
                                <button type="button" data-ganti-foto
                                        class="mt-3 inline-flex w-full items-center justify-center gap-2 rounded-lg border border-line bg-white px-3 py-2 text-[12px] font-bold text-espresso transition hover:bg-sand">
                                    @include('layouts.partials.icon', ['name' => 'camera', 'class' => 'h-4 w-4'])
                                    Ganti Foto
                                </button>
                                <input type="file" name="{{ $slot['id'] }}" accept="image/*" hidden data-foto-input>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Bagian 03 — testimoni --}}
        <section class="overflow-hidden rounded-2xl border border-line bg-white shadow-[0_1px_3px_rgba(20,20,20,0.05)]">
            <div class="flex flex-wrap items-start justify-between gap-3 px-5 pb-3 pt-4">
                <div class="flex items-start gap-3">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-espresso text-gold">
                        @include('layouts.partials.icon', ['name' => 'quote', 'class' => 'h-5 w-5'])
                    </span>
                    <div class="min-w-0">
                        <h2 class="text-[16px] font-extrabold leading-snug tracking-tight text-ink">Manajemen Testimoni Siswa &amp; Wali Murid</h2>
                        <p class="mt-1 max-w-md text-[12px] leading-relaxed text-muted">Kelola ulasan pilihan yang ditampilkan di halaman beranda.</p>
                    </div>
                </div>
                <div class="flex shrink-0 items-center gap-2.5">
                    <button type="button" data-tambah-testimoni
                            class="inline-flex items-center gap-2 whitespace-nowrap rounded-lg border border-line bg-white px-3 py-2 text-[12px] font-bold text-espresso transition hover:bg-sand">
                        @include('layouts.partials.icon', ['name' => 'plus', 'class' => 'h-3.5 w-3.5'])
                        Tambah Testimoni
                    </button>
                    <span class="shrink-0 whitespace-nowrap rounded-md border border-line bg-shell px-2.5 py-1.5 text-[10.5px] font-bold text-bark-500">Bagian 03</span>
                </div>
            </div>

            <div class="px-5 pb-5 pt-2">
                <div class="space-y-3" data-daftar-testimoni>
                    @foreach ($testimoni as $item)
                        <x-admin.testimoni-kartu :item="$item" />
                    @endforeach
                </div>

                <div data-kosong hidden class="rounded-xl border border-dashed border-line bg-shell px-5 py-9 text-center">
                    <span class="mx-auto grid h-11 w-11 place-items-center rounded-full bg-sandgold text-bronze">
                        @include('layouts.partials.icon', ['name' => 'quote', 'class' => 'h-5 w-5'])
                    </span>
                    <p class="mt-3 text-[13.5px] font-bold text-ink">Belum ada testimoni</p>
                    <p class="mx-auto mt-1 max-w-sm text-[12px] leading-relaxed text-muted">Tambahkan ulasan siswa atau wali murid agar halaman beranda tidak kosong.</p>
                    <button type="button" data-tambah-testimoni
                            class="mt-4 inline-flex items-center gap-2 rounded-lg bg-gold px-4 py-2.5 text-[12.5px] font-bold text-espresso transition hover:bg-palegold">
                        @include('layouts.partials.icon', ['name' => 'plus', 'class' => 'h-4 w-4'])
                        Tambah Testimoni
                    </button>
                </div>

                <template data-template-testimoni>
                    <x-admin.testimoni-kartu :item="[
                        'id' => null,
                        'inisial' => '',
                        'avatar' => 'bg-palegold text-espresso',
                        'nama' => '',
                        'meta' => '',
                        'rating' => 5,
                        'kutipan' => '',
                        'kategori' => 'Siswa Sukses',
                        'tayang' => true,
                    ]" />
                </template>
            </div>
        </section>
    </div>
</form>

{{-- Penegas status simpan --}}
<div data-toast hidden role="status" aria-live="polite"
     class="fixed bottom-5 right-5 z-50 flex max-w-[calc(100vw-2.5rem)] items-center gap-3 rounded-xl bg-espresso px-4 py-3.5 shadow-[0_8px_24px_rgba(20,20,20,0.25)]">
    <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-gold text-espresso">
        @include('layouts.partials.icon', ['name' => 'info', 'class' => 'h-4 w-4'])
    </span>
    <p data-toast-teks class="text-[12.5px] font-semibold text-white"></p>
</div>

<script>
    (() => {
        const form = document.querySelector('[data-pengaturan]');
        if (!form) {
            return;
        }

        const daftar = form.querySelector('[data-daftar-testimoni]');
        const kosong = form.querySelector('[data-kosong]');
        const template = form.querySelector('[data-template-testimoni]');
        const tombolSimpan = form.querySelector('[data-simpan]');
        const labelSimpan = form.querySelector('[data-simpan-label]');
        const labelAwalSimpan = labelSimpan ? labelSimpan.textContent : 'Simpan Semua Perubahan';
        const toast = document.querySelector('[data-toast]');
        const toastTeks = document.querySelector('[data-toast-teks]');
        const hapusIds = new Set();
        const kelasAvatar = 'grid h-11 w-11 shrink-0 place-items-center rounded-full text-[13px] font-extrabold';
        let timerToast;

        const beriToast = (pesan) => {
            if (!toast || !toastTeks) {
                return;
            }
            toastTeks.textContent = pesan;
            toast.hidden = false;
            window.clearTimeout(timerToast);
            timerToast = window.setTimeout(() => {
                toast.hidden = true;
            }, 3600);
        };

        const inisialDari = (nama) => {
            const kata = nama.trim().split(/\s+/).filter(Boolean);
            const hasil = ((kata[0] || '')[0] || '') + ((kata[1] || '')[0] || '');
            return hasil.toUpperCase() || '??';
        };

        const warnaAvatar = (kategori) => (kategori === 'Wali Murid' ? 'bg-espresso text-white' : 'bg-palegold text-espresso');

        const perbaruiBintang = (kartu, rating) => {
            const bungkus = kartu.querySelector('[data-bintang]');
            if (!bungkus) {
                return;
            }
            bungkus.querySelectorAll('svg').forEach((bintang, indeks) => {
                bintang.classList.toggle('text-gold', indeks < rating);
                bintang.classList.toggle('text-bark-200', indeks >= rating);
            });
            bungkus.setAttribute('aria-label', 'Rating ' + rating + ' dari 5');
        };

        const perbaruiAvatar = (kartu) => {
            if (kartu.dataset.id) {
                return;
            }
            const span = kartu.querySelector('[data-inisial-kartu]');
            if (span) {
                span.className = kelasAvatar + ' ' + warnaAvatar(kartu.dataset.kategori);
            }
        };

        const renderTampilan = (kartu) => {
            const data = kartu.dataset;
            const inisial = kartu.querySelector('[data-inisial-kartu]');
            const nama = kartu.querySelector('[data-nama-tampil]');
            const meta = kartu.querySelector('[data-meta-tampil]');
            const kutipan = kartu.querySelector('[data-kutipan-tampil]');

            if (inisial) {
                inisial.textContent = data.inisial || '??';
            }
            if (nama) {
                nama.textContent = data.nama || 'Nama testimoni belum diisi';
            }
            if (meta) {
                meta.textContent = data.meta || '';
            }
            if (kutipan) {
                kutipan.textContent = data.kutipan ? '\u201C' + data.kutipan + '\u201D' : 'Kutipan testimoni belum diisi.';
            }
            perbaruiBintang(kartu, parseInt(data.rating, 10) || 5);
        };

        const masukSunting = (kartu) => {
            const data = kartu.dataset;
            kartu.querySelector('[data-edit-nama]').value = data.nama;
            kartu.querySelector('[data-edit-meta]').value = data.meta;
            kartu.querySelector('[data-edit-kategori]').value = data.kategori;
            kartu.querySelector('[data-edit-rating]').value = data.rating;
            kartu.querySelector('[data-edit-kutipan]').value = data.kutipan;
            kartu.querySelector('[data-blok-tampilan]').hidden = true;
            kartu.querySelector('[data-blok-sunting]').hidden = false;
            data.sunting = '1';

            const tombol = kartu.querySelector('[data-sunting]');
            tombol.setAttribute('aria-pressed', 'true');
            tombol.setAttribute('aria-label', 'Simpan perubahan testimoni');
            kartu.querySelector('[data-ikon-sunting]').hidden = true;
            kartu.querySelector('[data-ikon-selesai]').hidden = false;
            kartu.querySelector('[data-edit-nama]').focus();
        };

        const sinkronDariInput = (kartu) => {
            if (kartu.dataset.sunting !== '1') {
                return;
            }
            const data = kartu.dataset;
            data.nama = kartu.querySelector('[data-edit-nama]').value.trim();
            data.meta = kartu.querySelector('[data-edit-meta]').value.trim();
            data.kategori = kartu.querySelector('[data-edit-kategori]').value;
            data.rating = kartu.querySelector('[data-edit-rating]').value;
            data.kutipan = kartu.querySelector('[data-edit-kutipan]').value.trim();
            data.inisial = inisialDari(data.nama);
            renderTampilan(kartu);
            perbaruiAvatar(kartu);
        };

        const keluarSunting = (kartu) => {
            sinkronDariInput(kartu);
            kartu.dataset.sunting = '0';
            kartu.querySelector('[data-blok-tampilan]').hidden = false;
            kartu.querySelector('[data-blok-sunting]').hidden = true;

            const tombol = kartu.querySelector('[data-sunting]');
            tombol.setAttribute('aria-pressed', 'false');
            tombol.setAttribute('aria-label', 'Sunting testimoni');
            kartu.querySelector('[data-ikon-sunting]').hidden = false;
            kartu.querySelector('[data-ikon-selesai]').hidden = true;
        };

        const perbaruiKosong = () => {
            if (kosong) {
                kosong.hidden = daftar.querySelectorAll('[data-testimoni]').length > 0;
            }
        };

        const tambahTestimoni = () => {
            if (!template) {
                return;
            }
            const kartu = template.content.firstElementChild.cloneNode(true);
            kartu.dataset.id = '';
            kartu.dataset.sunting = '0';
            daftar.appendChild(kartu);
            perbaruiKosong();
            masukSunting(kartu);
        };

        form.querySelectorAll('[data-tambah-testimoni]').forEach((tombol) => {
            tombol.addEventListener('click', tambahTestimoni);
        });

        daftar.addEventListener('click', (event) => {
            const tombolHapus = event.target.closest('[data-hapus]');
            if (tombolHapus) {
                const kartu = tombolHapus.closest('[data-testimoni]');
                if (kartu.dataset.id) {
                    hapusIds.add(kartu.dataset.id);
                }
                kartu.remove();
                perbaruiKosong();
                return;
            }

            const tombolSunting = event.target.closest('[data-sunting]');
            if (tombolSunting) {
                const kartu = tombolSunting.closest('[data-testimoni]');
                if (kartu.dataset.sunting === '1') {
                    keluarSunting(kartu);
                } else {
                    masukSunting(kartu);
                }
            }
        });

        daftar.addEventListener('change', (event) => {
            const kartu = event.target.closest('[data-testimoni]');
            if (!kartu) {
                return;
            }
            if (event.target.matches('[data-tayang-switch]')) {
                kartu.dataset.tayang = event.target.checked ? '1' : '0';
            }
            if (event.target.matches('[data-edit-kategori]')) {
                kartu.dataset.kategori = event.target.value;
                perbaruiAvatar(kartu);
            }
        });

        form.querySelectorAll('[data-foto-kartu]').forEach((kartu) => {
            const input = kartu.querySelector('[data-foto-input]');
            const tombol = kartu.querySelector('[data-ganti-foto]');
            tombol.addEventListener('click', () => input.click());
            input.addEventListener('change', () => {
                const berkas = input.files && input.files[0];
                if (!berkas) {
                    return;
                }
                kartu.querySelector('[data-foto-preview]').src = URL.createObjectURL(berkas);
            });
        });

        form.addEventListener('submit', (event) => {
            const kartuKurang = [...daftar.querySelectorAll('[data-testimoni]')].find((kartu) => {
                sinkronDariInput(kartu);
                return !kartu.dataset.nama || !kartu.dataset.kutipan;
            });

            if (kartuKurang) {
                event.preventDefault();
                if (kartuKurang.dataset.sunting !== '1') {
                    masukSunting(kartuKurang);
                }
                beriToast('Lengkapi nama dan kutipan testimoni sebelum menyimpan.');
                return;
            }

            form.querySelectorAll('[data-simpan-input]').forEach((input) => input.remove());

            const tambahInput = (nama, nilai) => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = nama;
                input.value = nilai;
                input.setAttribute('data-simpan-input', '');
                form.appendChild(input);
            };

            let indeks = 0;
            daftar.querySelectorAll('[data-testimoni]').forEach((kartu) => {
                const data = kartu.dataset;
                tambahInput('testimoni[' + indeks + '][id]', data.id || '');
                tambahInput('testimoni[' + indeks + '][nama]', data.nama);
                tambahInput('testimoni[' + indeks + '][meta]', data.meta);
                tambahInput('testimoni[' + indeks + '][rating]', data.rating);
                tambahInput('testimoni[' + indeks + '][kutipan]', data.kutipan);
                tambahInput('testimoni[' + indeks + '][kategori]', data.kategori);
                tambahInput('testimoni[' + indeks + '][tayang]', data.tayang === '0' ? '0' : '1');
                indeks += 1;
            });

            hapusIds.forEach((id) => tambahInput('testimoni_hapus[]', id));

            if (tombolSimpan) {
                tombolSimpan.disabled = true;
                if (labelSimpan) {
                    labelSimpan.textContent = 'Menyimpan...';
                }
            }
        });

        perbaruiKosong();
    })();
</script>
@endsection
