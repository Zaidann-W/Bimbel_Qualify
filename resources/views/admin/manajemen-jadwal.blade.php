@extends('layouts.admin')

@section('title', 'Manajemen Jadwal')

@section('content')
@php
    $inputClass = 'mt-1.5 w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] text-ink transition focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/30';
    $labelClass = 'text-[10.5px] font-bold uppercase tracking-[0.1em] text-muted';
@endphp

<section class="bg-white px-4 pb-6 pt-5 sm:px-6">
    <nav class="flex items-center gap-1.5 text-[11.5px] font-semibold text-bark-400" aria-label="Breadcrumb">
        <a href="{{ route('admin.absensiJadwal') }}" class="hover:text-bronze">Absensi &amp; Jadwal</a>
        <span aria-hidden="true">/</span>
        <span class="text-ink">Manajemen Jadwal</span>
    </nav>

    <div class="mt-2 flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
        <div class="max-w-2xl">
            <h1 class="text-[26px] font-extrabold tracking-tight text-ink">Manajemen Jadwal Sesi</h1>
            <p class="mt-2 max-w-xl text-[13px] leading-relaxed text-muted">
                Susun aturan jadwal mingguan, lalu generate sesi terjadwal per tanggal. Sesi yang sudah dibuat
                masih bisa diubah atau dibatalkan satu per satu.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            @if ($tab === 'aturan')
                <a href="{{ route('admin.manajemenJadwal.aturan.create') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-lg bg-espresso px-4 py-2.5 text-[13px] font-semibold text-white transition hover:bg-bark-800">
                    @include('layouts.partials.icon', ['name' => 'plus', 'class' => 'h-4 w-4 text-gold'])
                    Tambah Aturan
                </a>
            @else
                <form method="GET" action="{{ route('admin.manajemenJadwal') }}" class="flex items-center gap-2.5">
                    <input type="hidden" name="tab" value="sesi">
                    <label class="flex items-center gap-2 rounded-lg border border-line bg-white px-3 py-2.5 text-[12.5px] font-semibold text-ink">
                        @include('layouts.partials.icon', ['name' => 'calendar', 'class' => 'h-4 w-4 text-bronze'])
                        <input type="date" name="dari" value="{{ $dari->toDateString() }}"
                               onchange="this.form.submit()"
                               aria-label="Tanggal awal rentang sesi"
                               class="bg-transparent text-[12.5px] font-semibold text-ink focus:outline-none">
                    </label>
                    <label class="flex items-center gap-2 rounded-lg border border-line bg-white px-3 py-2.5 text-[12.5px] font-semibold text-ink">
                        <span class="text-bark-300" aria-hidden="true">s.d.</span>
                        <input type="date" name="sampai" value="{{ $sampai->toDateString() }}"
                               onchange="this.form.submit()"
                               aria-label="Tanggal akhir rentang sesi"
                               class="bg-transparent text-[12.5px] font-semibold text-ink focus:outline-none">
                    </label>
                </form>
            @endif
        </div>
    </div>
</section>

<div class="space-y-5 px-4 py-5 sm:px-6">

    @if (session('status'))
        <div class="rounded-lg border border-forest-500/30 bg-forest-50 px-4 py-3 text-[12.5px] font-semibold text-forest-600">
            {{ session('status') }}
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-lg border border-ember-500/30 bg-ember-100 px-4 py-3 text-[12.5px] font-semibold text-ember-600">
            {{ session('error') }}
        </div>
    @endif

    {{-- Ringkasan hasil generate sesi --}}
    @php($ringkasan = session('generate'))
    @if ($ringkasan)
        <section @class([
            'rounded-2xl border px-4 py-4',
            'border-forest-500/30 bg-forest-50' => $ringkasan['dibuat'] > 0,
            'border-gold/40 bg-sandgold' => $ringkasan['dibuat'] === 0,
        ])>
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="min-w-0">
                    <p @class([
                        'text-[13.5px] font-bold',
                        'text-forest-700' => $ringkasan['dibuat'] > 0,
                        'text-bronze' => $ringkasan['dibuat'] === 0,
                    ])>
                        {{ $ringkasan['dibuat'] }} sesi terjadwal dibuat dari aturan jadwal.
                    </p>
                    <p class="mt-1 text-[12px] font-medium text-bark-700">
                        @if ($ringkasan['dilewati'] > 0)
                            {{ $ringkasan['dilewati'] }} dilewati karena sesinya sudah ada.
                        @endif
                        @if ($ringkasan['bentrok'] > 0)
                            {{ $ringkasan['bentrok'] }} dilewati karena bentrok jadwal.
                        @endif
                        @if ($ringkasan['dilewati'] === 0 && $ringkasan['bentrok'] === 0 && $ringkasan['dibuat'] > 0)
                            Tidak ada sesi yang dilewati.
                        @endif
                    </p>
                </div>

                @if ($ringkasan['butuh_aturan'])
                    <a href="{{ route('admin.manajemenJadwal.aturan.create') }}"
                       class="inline-flex shrink-0 items-center gap-2 rounded-lg bg-espresso px-3.5 py-2 text-[12px] font-semibold text-white transition hover:bg-bark-800">
                        @include('layouts.partials.icon', ['name' => 'plus', 'class' => 'h-4 w-4 text-gold'])
                        Buat Aturan Jadwal
                    </a>
                @endif
            </div>

            @if ($ringkasan['detail'] !== [])
                <details class="mt-3">
                    <summary class="cursor-pointer text-[12px] font-bold text-bronze">Lihat rincian ({{ count($ringkasan['detail']) }} sesi dilewati)</summary>
                    <ul class="mt-2 space-y-1.5 border-t border-bronze/20 pt-2.5">
                        @foreach ($ringkasan['detail'] as $baris)
                            <li class="text-[11.5px] font-medium leading-snug text-bark-700">{{ $baris }}</li>
                        @endforeach
                    </ul>
                </details>
            @endif
        </section>
    @endif

    @if ($errors->any())
        <div class="rounded-lg border border-ember-500/30 bg-ember-100 px-4 py-3 text-[12.5px] font-semibold text-ember-600">
            <ul class="list-disc pl-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Pemilih tab --}}
    <nav class="flex gap-1 rounded-xl bg-sand p-1" aria-label="Bagian manajemen jadwal">
        @foreach ([
            'sesi' => 'Sesi Terjadwal',
            'aturan' => 'Aturan Mingguan',
            'ruang' => 'Ruang Belajar',
        ] as $key => $label)
            <a href="{{ route('admin.manajemenJadwal', ['tab' => $key]) }}"
               @class([
                   'flex flex-1 items-center justify-center gap-2 rounded-lg px-3 py-2.5 text-[12.5px] transition',
                   'border border-line bg-white font-bold text-ink shadow-[0_1px_2px_rgba(20,20,20,0.06)]' => $tab === $key,
                   'font-semibold text-bark-400 hover:bg-white/60' => $tab !== $key,
               ])>
                {{ $label }}
            </a>
        @endforeach
    </nav>

    @if ($tab === 'aturan')
        {{-- Daftar aturan jadwal mingguan --}}
        <section class="overflow-hidden rounded-2xl border border-line bg-white">
            <header class="flex flex-wrap items-center justify-between gap-3 px-5 py-4">
                <div class="flex items-center gap-2.5">
                    <span class="h-2 w-2 shrink-0 rounded-full bg-bronze"></span>
                    <h2 class="text-[15px] font-bold leading-snug text-ink">Aturan Jadwal Mingguan</h2>
                    <span class="rounded-full bg-sandgold px-2 py-0.5 text-[10.5px] font-bold text-bronze">{{ $aturan->count() }} Aturan</span>
                </div>
                <p class="text-[12px] font-medium text-muted">Aturan ini jadi template saat sesi digenerate.</p>
            </header>

            <div class="overflow-x-auto border-t border-line">
                <table class="w-full min-w-[860px] text-left">
                    <thead>
                        <tr class="bg-shell">
                            <th scope="col" class="px-5 py-3 text-[10.5px] font-bold uppercase tracking-[0.12em] text-muted">Hari</th>
                            <th scope="col" class="px-5 py-3 text-[10.5px] font-bold uppercase tracking-[0.12em] text-muted">Jam</th>
                            <th scope="col" class="px-5 py-3 text-[10.5px] font-bold uppercase tracking-[0.12em] text-muted">Rombel</th>
                            <th scope="col" class="px-5 py-3 text-[10.5px] font-bold uppercase tracking-[0.12em] text-muted">Mata Pelajaran</th>
                            <th scope="col" class="px-5 py-3 text-[10.5px] font-bold uppercase tracking-[0.12em] text-muted">Tentor</th>
                            <th scope="col" class="px-5 py-3 text-[10.5px] font-bold uppercase tracking-[0.12em] text-muted">Ruang</th>
                            <th scope="col" class="px-5 py-3 text-right text-[10.5px] font-bold uppercase tracking-[0.12em] text-muted">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($aturan as $rule)
                            <tr class="border-t border-line odd:bg-white even:bg-shell">
                                <td class="px-5 py-4 text-[12.5px] font-bold text-ink">{{ ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'][$rule->weekday - 1] }}</td>
                                <td class="px-5 py-4 text-[12.5px] font-semibold tabular-nums text-bark-500">{{ substr($rule->start_time, 0, 5) }} - {{ substr($rule->end_time, 0, 5) }}</td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-md border border-line bg-white px-2 py-1 text-[11.5px] font-bold text-ink">{{ $rule->classGroup?->code ?? '-' }}</span>
                                </td>
                                <td class="px-5 py-4 text-[12.5px] font-semibold text-bark-500">{{ $rule->subject?->name ?? '-' }}</td>
                                <td class="px-5 py-4 text-[12.5px] font-medium text-bark-500">{{ $rule->staff?->full_name_with_title ?? '-' }}</td>
                                <td class="px-5 py-4 text-[12.5px] font-medium text-bark-500">{{ $rule->room?->name ?? 'Tanpa ruang' }}</td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.manajemenJadwal.aturan.edit', $rule) }}" aria-label="Edit aturan {{ $rule->classGroup?->code }}"
                                           class="grid h-9 w-9 place-items-center rounded-lg border border-line bg-white text-bark-400 transition hover:bg-sand hover:text-espresso">
                                            @include('layouts.partials.icon', ['name' => 'pen-line', 'class' => 'h-4 w-4'])
                                        </a>
                                        <form method="POST" action="{{ route('admin.manajemenJadwal.aturan.destroy', $rule) }}"
                                              onsubmit="return confirm('Hapus aturan jadwal ini beserta sesi yang sudah dibuat?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" aria-label="Hapus aturan {{ $rule->classGroup?->code }}"
                                                    class="grid h-9 w-9 place-items-center rounded-lg border border-line bg-white text-bark-400 transition hover:bg-ember-100 hover:text-ember-600">
                                                @include('layouts.partials.icon', ['name' => 'trash', 'class' => 'h-4 w-4'])
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr class="border-t border-line">
                                <td colspan="7" class="px-5 py-12 text-center">
                                    <p class="text-[13.5px] font-bold text-ink">Belum ada aturan jadwal</p>
                                    <p class="mt-1.5 text-[12.5px] text-muted">Tambahkan aturan mingguan terlebih dahulu sebelum generates sesi.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @elseif ($tab === 'ruang')
        {{-- Ruang belajar --}}
        <section class="rounded-2xl border border-line bg-white p-5">
            <h2 class="text-[14.5px] font-bold text-ink">Tambah Ruang Belajar</h2>
            <p class="mt-1.5 text-[12.5px] leading-relaxed text-muted">
                Ruang dipakai pada aturan jadwal dan sesi terjadwal, sekaligus untuk memonitor ketersediaan ruang.
            </p>

            <form method="POST" action="{{ route('admin.manajemenJadwal.ruang.store') }}" class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @csrf
                <label class="block">
                    <span class="{{ $labelClass }}">Nama Ruang *</span>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: R. Bima" class="{{ $inputClass }}">
                </label>
                <label class="block">
                    <span class="{{ $labelClass }}">Lantai</span>
                    <input type="text" name="floor" value="{{ old('floor') }}" maxlength="10" placeholder="Contoh: Lt. 2" class="{{ $inputClass }}">
                </label>
                <label class="block">
                    <span class="{{ $labelClass }}">Kapasitas</span>
                    <input type="number" name="capacity" value="{{ old('capacity') }}" min="1" max="1000" placeholder="Contoh: 30" class="{{ $inputClass }}">
                </label>
                <label class="block">
                    <span class="{{ $labelClass }}">Status *</span>
                    <select name="status" required class="{{ $inputClass }}">
                        @foreach (['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', 'aktif') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>

                <div class="sm:col-span-2 lg:col-span-4">
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-lg bg-espresso px-5 py-2.5 text-[13px] font-semibold text-white transition hover:bg-bark-800">
                        @include('layouts.partials.icon', ['name' => 'plus', 'class' => 'h-4 w-4 text-gold'])
                        Tambah Ruang
                    </button>
                </div>
            </form>
        </section>

        <section class="rounded-2xl border border-line bg-white p-5">
            <header class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <span class="h-2 w-2 shrink-0 rounded-full bg-bronze"></span>
                    <h2 class="text-[15px] font-bold leading-snug text-ink">Daftar Ruang Belajar</h2>
                    <span class="rounded-full bg-sandgold px-2 py-0.5 text-[10.5px] font-bold text-bronze">{{ $ruangan->count() }} Ruang</span>
                </div>
                <p class="text-[12px] font-medium text-muted">Ubah data ruang pada kartu, lalu simpan.</p>
            </header>

            <div class="mt-4 grid grid-cols-1 gap-3 lg:grid-cols-2">
                @forelse ($ruangan as $ruang)
                    <article class="rounded-xl border border-line bg-shell p-4">
                        <form method="POST" action="{{ route('admin.manajemenJadwal.ruang.update', $ruang) }}">
                            @csrf
                            @method('PUT')
                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <label class="block">
                                    <span class="{{ $labelClass }}">Nama Ruang *</span>
                                    <input type="text" name="name" value="{{ $ruang->name }}" required maxlength="100" class="{{ $inputClass }}">
                                </label>
                                <label class="block">
                                    <span class="{{ $labelClass }}">Lantai</span>
                                    <input type="text" name="floor" value="{{ $ruang->floor }}" maxlength="10" class="{{ $inputClass }}">
                                </label>
                                <label class="block">
                                    <span class="{{ $labelClass }}">Kapasitas</span>
                                    <input type="number" name="capacity" value="{{ $ruang->capacity }}" min="1" max="1000" class="{{ $inputClass }}">
                                </label>
                                <label class="block">
                                    <span class="{{ $labelClass }}">Status *</span>
                                    <select name="status" required class="{{ $inputClass }}">
                                        @foreach (['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif'] as $value => $label)
                                            <option value="{{ $value }}" @selected($ruang->status === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </label>
                            </div>

                            <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
                                <p class="text-[11.5px] font-medium text-muted">Dipakai {{ $ruang->class_sessions_count }} sesi terjadwal.</p>
                                <button type="submit"
                                        class="inline-flex items-center gap-1.5 rounded-lg bg-espresso px-3.5 py-2 text-[12px] font-semibold text-white transition hover:bg-bark-800">
                                    @include('layouts.partials.icon', ['name' => 'save', 'class' => 'h-4 w-4 text-gold'])
                                    Simpan
                                </button>
                            </div>
                        </form>

                        <form method="POST" action="{{ route('admin.manajemenJadwal.ruang.destroy', $ruang) }}" class="mt-2 text-right"
                              onsubmit="return confirm('Hapus ruang {{ $ruang->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-line bg-white px-3 py-1.5 text-[11.5px] font-semibold text-bark-500 transition hover:bg-ember-100 hover:text-ember-600">
                                @include('layouts.partials.icon', ['name' => 'trash', 'class' => 'h-3.5 w-3.5'])
                                Hapus ruang
                            </button>
                        </form>
                    </article>
                @empty
                    <p class="col-span-full rounded-xl border border-dashed border-line bg-cream px-4 py-8 text-center text-[12.5px] text-muted">
                        Belum ada ruang belajar. Tambahkan ruang lewat formulir di atas.
                    </p>
                @endforelse
            </div>
        </section>
    @else
        {{-- Formulir buat aturan mingguan & generate sesi sekaligus --}}
        <section class="rounded-2xl border border-line bg-white p-5">
            <h2 class="text-[14.5px] font-bold text-ink">Buat Aturan &amp; Generate Sesi</h2>
            <p class="mt-1.5 text-[12.5px] leading-relaxed text-muted">
                Isi aturan jadwal mingguan dan rentang tanggal. Sesi akan langsung dibuat
                dari aturan ini pada tiap tanggal yang cocok hari-nya. Ruang belajar boleh dikosongkan.
            </p>

            <form method="POST" action="{{ route('admin.manajemenJadwal.aturan.sesi') }}" class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @csrf

                <label class="block">
                    <span class="{{ $labelClass }}">Rombel *</span>
                    <select name="class_group_id" required class="{{ $inputClass }}" id="rombel-select">
                        <option value="">Pilih rombel</option>
                        @foreach ($kelas as $item)
                            <option value="{{ $item->id }}" data-code="{{ $item->code }}">{{ $item->code }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="block lg:col-span-2">
                    <span class="{{ $labelClass }}">Mata Pelajaran *</span>
                    <div class="mt-1.5 relative" id="subject-multi-select">
                        @php($selectedSubjectIds = array_map('intval', explode(',', (string) old('subject_ids', ''))))
                        <!-- Hidden input untuk form submission (dikontrol JS) -->
                        <input type="hidden" name="subject_ids" value="{{ old('subject_ids', '') }}" />

                        <!-- Trigger tombol -->
                        <button type="button" id="subject-select-trigger"
                                class="w-full flex items-center justify-between gap-2 rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] text-ink transition focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/30"
                                aria-expanded="false" aria-haspopup="listbox"
                                disabled
                                title="Pilih rombel terlebih dahulu">
                            <span id="subject-select-display" class="flex-1 min-w-0 text-left overflow-hidden text-ellipsis whitespace-nowrap text-muted">Pilih mata pelajaran</span>
                            <span id="subject-select-count" class="hidden shrink-0 text-[10px] font-bold bg-bronze/10 text-bronze px-1.5 py-0.5 rounded">0</span>
                            @include('layouts.partials.icon', ['name' => 'chevron-down', 'class' => 'h-4 w-4 text-bark-300 shrink-0 transition-transform duration-200', 'aria-hidden' => 'true'])
                        </button>

                        <!-- Panel dropdown -->
                        <div id="subject-select-dropdown"
                             class="hidden absolute z-50 mt-1 w-full rounded-lg border border-line bg-white shadow-xl max-h-80 overflow-hidden flex flex-col">
                            <!-- Search -->
                            <div class="px-3 py-2 border-b border-line">
                                <input type="search" id="subject-select-search"
                                       placeholder="Cari mata pelajaran..."
                                       class="w-full rounded-lg border border-line bg-white px-3 py-2 text-[12.5px] text-ink focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/30">
                            </div>
                            <!-- Opsi -->
                            <div id="subject-select-options" class="max-h-64 overflow-y-auto">
                                @foreach ($mapel as $item)
                                    @php($isChecked = in_array($item->id, $selectedSubjectIds))
                                    @php($isSma = in_array($item->id, [14, 15, 17, 18, 19, 20]))
                                    @php($level = $isSma ? 'sma' : 'sd_smp')
                                    <label class="flex items-center gap-3 px-3 py-2.5 cursor-pointer hover:bg-sand border-b border-line/50 last:border-0 group"
                                           data-subject-id="{{ $item->id }}"
                                           data-level="{{ $level }}"
                                           data-name="{{ $item->name }}">
                                        <input type="checkbox" value="{{ $item->id }}"
                                               {{ $isChecked ? 'checked' : '' }}
                                               class="subject-checkbox sr-only peer" />
                                        <div class="shrink-0 relative h-5 w-5 rounded border border-line checked:border-gold checked:bg-gold peer-checked:bg-gold peer-checked:border-gold after:content-[''] after:absolute after:h-2.5 after:w-2.5 after:bg-white after:opacity-0 peer-checked:after:opacity-100 after:left-[50%] after:top-[50%] after:-translate-x-1/2 after:-translate-y-1/2"></div>
                                        <span class="text-[12.5px] text-ink group-hover:text-bronze">{{ $item->name }}</span>
                                    </label>
                                @endforeach
                                @if ($mapel->isEmpty())
                                    <div class="px-3 py-3 text-[12px] text-center text-muted">Tidak ada mata pelajaran</div>
                                @endif
                            </div>
                        </div>

                        <!-- Chip pilihan -->
                        <div id="subject-selected-chips" class="flex flex-wrap gap-1.5 mt-2"></div>
                    </div>
                </label>

                <label class="block">
                    <span class="{{ $labelClass }}">Tentor *</span>
                    <select name="staff_id" required class="{{ $inputClass }}">
                        <option value="">Pilih tentor</option>
                        @foreach ($tentor as $item)
                            <option value="{{ $item->id }}">{{ $item->full_name_with_title }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="block">
                    <span class="{{ $labelClass }}">Ruang (opsional)</span>
                    <select name="room_id" class="{{ $inputClass }}">
                        <option value="">Tanpa ruang</option>
                        @foreach ($ruangan as $item)
                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="block">
                    <span class="{{ $labelClass }}">Mulai (default 16:30) *</span>
                    <input type="time" name="start_time" value="16:30" required class="{{ $inputClass }}">
                </label>

                <label class="block">
                    <span class="{{ $labelClass }}">Selesai (default 18:00) *</span>
                    <input type="time" name="end_time" value="18:00" required class="{{ $inputClass }}">
                </label>

                <label class="block">
                    <span class="{{ $labelClass }}">Hari *</span>
                    <select name="weekday" required class="{{ $inputClass }}">
                        @foreach ([1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'] as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="block lg:col-span-2">
                    <span class="{{ $labelClass }}">Dari Tanggal *</span>
                    <input type="date" id="aturan-dari" name="from_date" value="{{ old('from_date', $dari->toDateString()) }}" required class="{{ $inputClass }}">
                </label>

                <label class="block lg:col-span-2">
                    <span class="{{ $labelClass }}">Sampai Tanggal *</span>
                    <input type="date" id="aturan-sampai" name="to_date" value="{{ old('to_date', $sampai->toDateString()) }}" required class="{{ $inputClass }}">
                </label>

                <div class="lg:col-span-4 flex items-end">
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-lg bg-espresso px-5 py-2.5 text-[13px] font-semibold text-white transition hover:bg-bark-800">
                        @include('layouts.partials.icon', ['name' => 'calendar', 'class' => 'h-4 w-4 text-gold'])
                        Buat Aturan &amp; Generate Sesi
                    </button>
                </div>
            </form>
        </section>

        {{-- Daftar sesi terjadwal pada rentang aktif --}}
        <section class="overflow-hidden rounded-2xl border border-line bg-white">
            <header class="flex flex-wrap items-center justify-between gap-3 px-5 py-4">
                <div class="flex items-center gap-2.5">
                    <span class="h-2 w-2 shrink-0 rounded-full bg-bronze"></span>
                    <h2 class="text-[15px] font-bold leading-snug text-ink">Sesi Terjadwal</h2>
                    <span class="rounded-full bg-sandgold px-2 py-0.5 text-[10.5px] font-bold text-bronze">{{ $sesi->total() }} Sesi</span>
                </div>
                <p class="text-[12px] font-medium text-muted">
                    {{ $dari->locale('id')->translatedFormat('d M Y') }} — {{ $sampai->locale('id')->translatedFormat('d M Y') }}
                </p>
            </header>

            {{-- Filter status sesi --}}
            <div class="flex flex-wrap items-center gap-2 border-t border-line px-5 py-3">
                <span class="shrink-0 text-[10.5px] font-bold uppercase tracking-[0.12em] text-muted">Status</span>
                @foreach ([
                    null => 'Semua',
                    'terjadwal' => 'Terjadwal',
                    'selesai' => 'Selesai',
                    'dibatalkan' => 'Dibatalkan',
                ] as $nilai => $label)
                    <a href="{{ route('admin.manajemenJadwal', array_filter([
                        'tab' => 'sesi',
                        'dari' => $dari->toDateString(),
                        'sampai' => $sampai->toDateString(),
                        'status' => $nilai,
                    ], fn ($item) => $item !== null)) }}"
                       @class([
                           'rounded-lg px-3 py-1.5 text-[11.5px] font-semibold transition',
                           'bg-espresso text-white' => $status === $nilai,
                           'border border-line bg-white text-espresso hover:bg-sand' => $status !== $nilai,
                       ])>
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <div class="overflow-x-auto border-t border-line">
                <table class="w-full min-w-[960px] text-left">
                    <thead>
                        <tr class="bg-shell">
                            <th scope="col" class="px-5 py-3 text-[10.5px] font-bold uppercase tracking-[0.12em] text-muted">Tanggal</th>
                            <th scope="col" class="px-5 py-3 text-[10.5px] font-bold uppercase tracking-[0.12em] text-muted">Jam</th>
                            <th scope="col" class="px-5 py-3 text-[10.5px] font-bold uppercase tracking-[0.12em] text-muted">Rombel</th>
                            <th scope="col" class="px-5 py-3 text-[10.5px] font-bold uppercase tracking-[0.12em] text-muted">Mata Pelajaran</th>
                            <th scope="col" class="px-5 py-3 text-[10.5px] font-bold uppercase tracking-[0.12em] text-muted">Tentor</th>
                            <th scope="col" class="px-5 py-3 text-[10.5px] font-bold uppercase tracking-[0.12em] text-muted">Ruang</th>
                            <th scope="col" class="px-5 py-3 text-[10.5px] font-bold uppercase tracking-[0.12em] text-muted">Status</th>
                            <th scope="col" class="px-5 py-3 text-right text-[10.5px] font-bold uppercase tracking-[0.12em] text-muted">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($sesi as $item)
                            <tr class="border-t border-line odd:bg-white even:bg-shell">
                                <td class="px-5 py-4">
                                    <span class="text-[12.5px] font-bold text-ink">{{ $item->tanggal->locale('id')->translatedFormat('l, d M Y') }}</span>
                                </td>
                                <td class="px-5 py-4 text-[12.5px] font-bold tabular-nums text-ink">{{ substr($item->start_time, 0, 5) }} - {{ substr($item->end_time, 0, 5) }}</td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-md border border-line bg-white px-2 py-1 text-[11.5px] font-bold text-ink">{{ $item->classGroup?->code ?? '-' }}</span>
                                </td>
                                <td class="px-5 py-4 text-[12.5px] font-semibold text-bark-500">{{ $item->subject?->name ?? '-' }}</td>
                                <td class="px-5 py-4 text-[12.5px] font-medium text-bark-500">{{ $item->staff?->full_name_with_title ?? '-' }}</td>
                                <td class="px-5 py-4 text-[12.5px] font-medium text-bark-500">{{ $item->room?->name ?? 'Tanpa ruang' }}</td>
                                <td class="px-5 py-4">
                                    <span @class([
                                        'inline-flex rounded-lg px-2.5 py-1.5 text-[11px] font-bold leading-tight',
                                        'bg-sandgold text-bronze' => $item->status_efektif === 'terjadwal',
                                        'bg-palegold text-espresso' => $item->status_efektif === 'berlangsung',
                                        'bg-forest-50 text-forest-600' => $item->status_efektif === 'selesai',
                                        'bg-ember-100 text-ember-600' => $item->status_efektif === 'dibatalkan',
                                    ])>{{ ucfirst($item->status_efektif) }}</span>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.manajemenJadwal.sesi.edit', array_merge(['classSession' => $item], ['dari' => $dari->toDateString(), 'sampai' => $sampai->toDateString()])) }}"
                                           aria-label="Ubah sesi {{ $item->classGroup?->code }}"
                                           class="grid h-9 w-9 place-items-center rounded-lg border border-line bg-white text-bark-400 transition hover:bg-sand hover:text-espresso">
                                            @include('layouts.partials.icon', ['name' => 'pen-line', 'class' => 'h-4 w-4'])
                                        </a>
                                        @if ($item->status_efektif !== 'dibatalkan')
                                            <form method="POST" action="{{ route('admin.manajemenJadwal.sesi.batalkan', $item) }}"
                                                  onsubmit="return confirm('Batalkan sesi ini?')">
                                                @csrf
                                                <input type="hidden" name="dari" value="{{ $dari->toDateString() }}">
                                                <input type="hidden" name="sampai" value="{{ $sampai->toDateString() }}">
                                                <button type="submit" aria-label="Batalkan sesi {{ $item->classGroup?->code }}"
                                                        class="grid h-9 w-9 place-items-center rounded-lg border border-line bg-white text-bark-400 transition hover:bg-ember-100 hover:text-ember-600">
                                                    @include('layouts.partials.icon', ['name' => 'x', 'class' => 'h-4 w-4'])
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr class="border-t border-line">
                                <td colspan="8" class="px-5 py-12 text-center">
                                    @if ($jumlahAturan === 0)
                                        <p class="text-[13.5px] font-bold text-ink">Belum ada aturan jadwal mingguan</p>
                                        <p class="mt-1.5 text-[12.5px] text-muted">
                                            Sesi terjadwal dibangun dari aturan mingguan. Buat aturan dulu di tab
                                            <a href="{{ route('admin.manajemenJadwal', ['tab' => 'aturan']) }}" class="font-semibold text-bronze underline underline-offset-2">Aturan Mingguan</a>,
                                            baru tekan Generate Sesi.
                                        </p>
                                    @else
                                        <p class="text-[13.5px] font-bold text-ink">Belum ada sesi pada rentang ini</p>
                                        <p class="mt-1.5 text-[12.5px] text-muted">
                                            Aturan minggu ini tidak jatuh pada rentang
                                            {{ $dari->locale('id')->translatedFormat('d M Y') }} — {{ $sampai->locale('id')->translatedFormat('d M Y') }}.
                                            Ubah rentang tanggal atau tekan Generate Sesi.
                                        </p>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($sesi->total() > 0)
                <footer class="flex flex-col gap-3 border-t border-line px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-[12px] leading-snug text-muted">
                        Menampilkan <span class="font-bold text-ink">{{ $sesi->firstItem() ?? 0 }} – {{ $sesi->lastItem() ?? 0 }}</span>
                        dari <span class="font-bold text-ink">{{ $sesi->total() }}</span> sesi terjadwal
                    </p>

                    <nav class="flex items-center gap-1.5" aria-label="Navigasi halaman daftar sesi">
                        @if ($sesi->onFirstPage())
                            <span aria-hidden="true" class="grid h-8 w-8 place-items-center rounded-lg border border-line bg-white text-bark-300">
                                @include('layouts.partials.icon', ['name' => 'chevron-right', 'class' => 'h-4 w-4 rotate-180'])
                            </span>
                        @else
                            <a href="{{ $sesi->previousPageUrl() }}" aria-label="Halaman sebelumnya"
                               class="grid h-8 w-8 place-items-center rounded-lg border border-line bg-white text-espresso transition hover:bg-sand">
                                @include('layouts.partials.icon', ['name' => 'chevron-right', 'class' => 'h-4 w-4 rotate-180'])
                            </a>
                        @endif

                        <span class="px-2 text-[12.5px] font-semibold text-bark-500">Halaman {{ $sesi->currentPage() }} / {{ $sesi->lastPage() }}</span>

                        @if ($sesi->hasMorePages())
                            <a href="{{ $sesi->nextPageUrl() }}" aria-label="Halaman berikutnya"
                               class="grid h-8 w-8 place-items-center rounded-lg border border-line bg-white text-espresso transition hover:bg-sand">
                                @include('layouts.partials.icon', ['name' => 'chevron-right', 'class' => 'h-4 w-4'])
                            </a>
                        @else
                            <span aria-hidden="true" class="grid h-8 w-8 place-items-center rounded-lg border border-line bg-white text-bark-300">
                                @include('layouts.partials.icon', ['name' => 'chevron-right', 'class' => 'h-4 w-4'])
                            </span>
                        @endif
                    </nav>
                </footer>
            @endif
        </section>
    @endif
</div>

@if ($tab === 'sesi')
    <script>
        (() => {
            const dari = document.getElementById('aturan-dari');
            const sampai = document.getElementById('aturan-sampai');

            if (! dari || ! sampai) {
                return;
            }

            const format = (tanggal) => {
                const bulan = String(tanggal.getMonth() + 1).padStart(2, '0');
                const hari = String(tanggal.getDate()).padStart(2, '0');

                return `${tanggal.getFullYear()}-${bulan}-${hari}`;
            };

            // Awal minggu berjalan mengikuti kalender Indonesia (Senin-Minggu).
            const awalMinggu = (tanggal) => {
                const hasil = new Date(tanggal);
                const hari = (hasil.getDay() + 6) % 7;

                hasil.setDate(hasil.getDate() - hari);

                return hasil;
            };

            document.querySelectorAll('[data-preset]').forEach((tombol) => {
                tombol.addEventListener('click', () => {
                    const sekarang = new Date();

                    if (tombol.dataset.preset === 'minggu-ini') {
                        const awal = awalMinggu(sekarang);
                        const akhir = new Date(awal);
                        akhir.setDate(awal.getDate() + 6);

                        dari.value = format(awal);
                        sampai.value = format(akhir);

                        return;
                    }

                    if (tombol.dataset.preset === 'bulan-ini') {
                        const akhir = new Date(sekarang.getFullYear(), sekarang.getMonth() + 1, 0);

                        dari.value = format(new Date(sekarang.getFullYear(), sekarang.getMonth(), 1));
                        sampai.value = format(akhir);

                        return;
                    }
                });
            });
        })();

        // Multi-select dropdown untuk Mata Pelajaran
        (() => {
            const wadah = document.getElementById('subject-multi-select');
            const trigger = document.getElementById('subject-select-trigger');
            const dropdown = document.getElementById('subject-select-dropdown');
            const search = document.getElementById('subject-select-search');
            const options = document.getElementById('subject-select-options');
            const display = document.getElementById('subject-select-display');
            const countBadge = document.getElementById('subject-select-count');
            const chips = document.getElementById('subject-selected-chips');
            const hiddenInput = wadah.querySelector('input[name="subject_ids"]');
            const checkboxes = options.querySelectorAll('.subject-checkbox');
            const icon = trigger.querySelector('svg');

            let selected = new Set(Array.from(checkboxes)
                .filter((cb) => cb.checked)
                .map((cb) => cb.value));

            const updateUI = () => {
                // Hanya hitung subject yang terlihat (tidak disembunyikan search atau filter level)
                const visibleSelected = Array.from(selected).filter((id) => {
                    const cb = options.querySelector(`input[value="${id}"]`);
                    const label = cb?.closest('label');
                    return label && !label.classList.contains('hidden') && !label.classList.contains('level-hidden');
                });

                // Update hidden input (form submission) - kirim semua yang terpilih, tidak hanya yang terlihat
                hiddenInput.value = Array.from(selected).join(',');

                // Update trigger display
                if (visibleSelected.length === 0) {
                    display.textContent = 'Pilih mata pelajaran';
                    display.className = 'flex-1 min-w-0 text-left overflow-hidden text-ellipsis whitespace-nowrap text-muted';
                    countBadge.classList.add('hidden');
                } else {
                    const pertamaId = visibleSelected[0];
                    const pertama = options.querySelector(`input[value="${pertamaId}"]`).closest('label').querySelector('span:last-child').textContent;
                    display.textContent = visibleSelected.length > 1
                        ? `${pertama} + ${visibleSelected.length - 1} lainnya`
                        : pertama;
                    display.className = 'flex-1 min-w-0 text-left overflow-hidden text-ellipsis whitespace-nowrap text-ink font-semibold';
                    countBadge.textContent = visibleSelected.length;
                    countBadge.classList.remove('hidden');
                }

                // Rotate icon
                icon.style.transform = dropdown.classList.contains('hidden') ? 'rotate(0deg)' : 'rotate(180deg)';

                // Rebuild chips - hanya untuk subject yang terlihat
                chips.innerHTML = '';
                visibleSelected.forEach((id) => {
                    const cb = options.querySelector(`input[value="${id}"]`);
                    const label = cb.closest('label');
                    const nama = label.querySelector('span:last-child').textContent;
                    const chip = document.createElement('span');
                    chip.className = 'inline-flex items-center gap-1.5 rounded-lg bg-sandgold px-2 py-1 text-[11px] font-bold text-bronze';
                    chip.innerHTML = `
                        ${nama}
                        <button type="button" data-remove="${id}" class="ml-1 shrink-0 h-5 w-5 rounded-full bg-white/50 flex items-center justify-center text-[10px] font-bold text-bronze hover:bg-white/70 hover:text-ember-600" aria-label="Hapus ${nama}">
                            ×
                        </button>
                    `;
                    chips.appendChild(chip);
                });

                // Sync checkbox checked state
                checkboxes.forEach((cb) => {
                    cb.checked = selected.has(cb.value);
                });
            };

            const toggleDropdown = () => {
                const terbuka = !dropdown.classList.contains('hidden');
                dropdown.classList.toggle('hidden', terbuka);
                trigger.setAttribute('aria-expanded', String(!terbuka));
                if (!terbuka) search.focus();
            };

            trigger.addEventListener('click', toggleDropdown);

            search.addEventListener('input', (e) => {
                const kata = e.target.value.toLowerCase();
                options.querySelectorAll('label').forEach((label) => {
                    label.classList.toggle('hidden', !label.textContent.toLowerCase().includes(kata));
                });
                filterByRombel();
            });

            options.addEventListener('change', (e) => {
                if (e.target.classList.contains('subject-checkbox')) {
                    if (e.target.checked) {
                        selected.add(e.target.value);
                    } else {
                        selected.delete(e.target.value);
                    }
                    updateUI();
                }
            });

            chips.addEventListener('click', (e) => {
                const btn = e.target.closest('button[data-remove]');
                if (btn) {
                    selected.delete(btn.dataset.remove);
                    updateUI();
                }
            });

            // Klik di luar untuk menutup
            document.addEventListener('click', (e) => {
                if (!wadah.contains(e.target)) {
                    dropdown.classList.add('hidden');
                    trigger.setAttribute('aria-expanded', 'false');
                }
            });

            // Filter mata pelajaran berdasarkan rombel (level + dedup nama)
            const rombelSelect = document.getElementById('rombel-select');
            const smaCodes = ['10.1', '10.2', '11.1', '11.2', '12.1', '12.2'];

            // CSS untuk menyembunyikan opsi yang tidak sesuai level rombel
            const style = document.createElement('style');
            style.textContent = '.level-hidden { display: none !important; }';
            document.head.appendChild(style);

            const filterByRombel = () => {
                if (!rombelSelect) return;
                const selectedOption = rombelSelect.options[rombelSelect.selectedIndex];
                const rombelCode = selectedOption?.dataset?.code ?? '';
                const isSma = smaCodes.includes(rombelCode);
                const targetLevel = isSma ? 'sma' : 'sd_smp';

                const seenNames = new Set();

                options.querySelectorAll('label[data-level]').forEach((label) => {
                    const matchLevel = label.dataset.level === targetLevel;
                    const name = label.dataset.name ?? '';

                    // Hide if wrong level OR duplicate name within same level
                    if (!matchLevel || seenNames.has(name)) {
                        label.classList.add('level-hidden');
                        return;
                    }

                    seenNames.add(name);
                    label.classList.remove('level-hidden');
                });

                // Deselect subject yang sekarang disembunyikan oleh filter level
                options.querySelectorAll('.subject-checkbox:checked').forEach((cb) => {
                    const label = cb.closest('label');
                    if (label && label.classList.contains('level-hidden')) {
                        cb.checked = false;
                        selected.delete(cb.value);
                    }
                });

                // Enable trigger hanya setelah rombel dipilih
                const hasRombel = rombelSelect.value !== '';
                trigger.disabled = !hasRombel;
                trigger.title = hasRombel ? '' : 'Pilih rombel terlebih dahulu';

                updateUI();
            };

            if (rombelSelect) {
                rombelSelect.addEventListener('change', filterByRombel);
                filterByRombel();
            }

            // Inisialisasi chip dari old input
            updateUI();
        })();
    </script>
@endif
@endsection
