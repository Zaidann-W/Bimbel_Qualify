{{-- Pola jadwal tersimpan: dipakai proses generate sesi, disimpan agar tidak perlu diisi ulang. --}}
<details class="overflow-hidden rounded-2xl border border-line bg-white">
    <summary class="flex cursor-pointer flex-wrap items-center justify-between gap-3 px-5 py-4">
        <div class="flex items-center gap-2.5">
            <span class="h-2 w-2 shrink-0 rounded-full bg-bronze"></span>
            <h2 class="text-[15px] font-bold leading-snug text-ink">Aturan Jadwal Mingguan</h2>
            <span class="rounded-full bg-sandgold px-2 py-0.5 text-[10.5px] font-bold text-bronze">{{ $aturan->count() }} Aturan</span>
        </div>
        <p class="text-[12px] font-medium text-muted">Pola pengulangan yang dipakai saat generate sesi. Klik untuk buka.</p>
    </summary>

    <div class="flex flex-wrap items-center justify-between gap-2.5 border-t border-line px-5 py-3">
        <p class="text-[11.5px] leading-snug text-muted">
            Daftar pola yang dipakai membuat sesi. Untuk mengubah jadwal, ubah sesinya per tanggal di tabel atas.
            Menghapus aturan akan membatalkan sesi mendatang dari pola tersebut.
        </p>
    </div>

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
                                <form method="POST" action="{{ route('admin.manajemenJadwal.aturan.destroy', $rule) }}"
                                      onsubmit="return confirm('Hapus aturan jadwal ini? Sesi mendatang dari pola ini ikut dibatalkan, sesi lampau tetap tersimpan.')">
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
                        <td colspan="7" class="px-5 py-10 text-center">
                            <p class="text-[13.5px] font-bold text-ink">Belum ada aturan jadwal</p>
                            <p class="mt-1.5 text-[12.5px] text-muted">Formulir Buat Jadwal di atas otomatis menyimpan polanya di sini.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</details>
