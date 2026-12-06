{{-- Formulir ajukan soal / PR baru (QualiFix). Trigger: [data-qualifix-ajukan-open]. Action: siswa.qualifix.store --}}
@props(['subjects' => collect()])
@php
    $selectedSubjectId = (string) old('subject_id', $subjects->first()?->id ?? '');
    $hasFormErrors = $errors->any();
@endphp
<div id="qualifix-ajukan-modal" class="fixed inset-0 z-50 {{ $hasFormErrors ? '' : 'hidden' }} overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="qualifix-ajukan-title" tabindex="-1">
    <div class="fixed inset-0 bg-bark-900/50" data-ajukan-close></div>
    <div class="relative flex min-h-full items-start justify-center p-4 sm:p-8">
        <div class="w-full max-w-xl overflow-hidden rounded-2xl bg-white shadow-2xl">

            {{-- Header --}}
            <header class="relative border-b border-bark-100 bg-bark-50 px-6 py-5">
                <button type="button" data-ajukan-close aria-label="Tutup formulir pertanyaan"
                        class="absolute right-4 top-4 grid h-8 w-8 place-items-center rounded-lg text-bark-400 transition hover:bg-bark-100 hover:text-bark-700">
                    @include('layouts.partials.icon', ['name' => 'x', 'class' => 'h-4 w-4'])
                </button>
                <div class="flex items-center gap-2.5">
                    <div class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-ember-100 text-ember-600">
                        @include('layouts.partials.icon', ['name' => 'message-circle', 'class' => 'h-[18px] w-[18px]'])
                    </div>
                    <div class="pr-8">
                        <h3 id="qualifix-ajukan-title" class="text-[15.5px] font-bold text-bark-800">Ajukan Pertanyaan / Tugas PR Baru</h3>
                        <p class="mt-0.5 text-[11.5px] text-bark-400">Langsung ke Master Tutor Qualify sesuai mapel</p>
                    </div>
                </div>
            </header>

            <form action="{{ route('siswa.qualifix.store') }}" method="POST" enctype="multipart/form-data" data-ajukan-form id="ajukan-form">
                @csrf

                <div class="space-y-5 px-6 py-5">

                    {{-- Pilih mapel --}}
                    <fieldset>
                        <legend class="text-[12.5px] font-bold text-bark-700">Pilih Mata Pelajaran <span class="text-ember-500">*</span></legend>
                        <input type="hidden" name="subject_id" id="ajukan-subject-id" value="{{ $selectedSubjectId }}">
                        <div class="mt-2 grid grid-cols-2 gap-2" data-ajukan-options>
                            @foreach ($subjects as $mapel)
                                @php $isSelected = (string) $mapel->id === $selectedSubjectId; @endphp
                                <button type="button" role="radio" aria-checked="{{ $isSelected ? 'true' : 'false' }}"
                                        data-ajukan-option data-subject-id="{{ $mapel->id }}"
                                        @class([
                                            'flex items-center gap-2 rounded-lg border px-3 py-2 text-[12px] font-semibold transition',
                                            'border-ember-300 bg-ember-50 text-ember-700' => $isSelected,
                                            'border-bark-200 bg-white text-bark-500 hover:bg-bark-50' => ! $isSelected,
                                        ])>{{ $mapel->name }}</button>
                            @endforeach
                        </div>
                        @error('subject_id')
                            <p class="mt-1.5 text-[11.5px] font-medium text-red-600">{{ $message }}</p>
                        @enderror
                        <p id="ajukan-subject-error" class="mt-1.5 hidden text-[11.5px] font-medium text-red-600"></p>
                    </fieldset>

                    {{-- Judul soal --}}
                    <div>
                        <label for="ajukan-judul" class="text-[12.5px] font-bold text-bark-700">Judul / Topik Soal <span class="text-ember-500">*</span></label>
                        <input id="ajukan-judul" name="title" type="text" required value="{{ old('title') }}"
                               placeholder="Contoh: Barisan Geometri Bertingkat"
                               class="mt-2 w-full rounded-xl border {{ $errors->has('title') ? 'border-red-400' : 'border-bark-200' }} bg-white px-4 py-3 text-[13px] text-bark-700 placeholder:text-bark-300 focus:border-ember-300 focus:outline-none focus:ring-2 focus:ring-ember-100">
                        @error('title')
                            <p class="mt-1.5 text-[11.5px] font-medium text-red-600">{{ $message }}</p>
                        @enderror
                        <p id="ajukan-judul-error" class="mt-1.5 hidden text-[11.5px] font-medium text-red-600"></p>
                    </div>

                    {{-- Isi soal --}}
                    <div>
                        <label for="ajukan-isi" class="text-[12.5px] font-bold text-bark-700">Isi Soal / Pertanyaan <span class="text-ember-500">*</span></label>
                        <textarea id="ajukan-isi" name="question" rows="5" required placeholder="Tulis soal atau pertanyaanmu di sini…"
                                  class="mt-2 w-full rounded-xl border {{ $errors->has('question') ? 'border-red-400' : 'border-bark-200' }} bg-white px-4 py-3 text-[13px] leading-relaxed text-bark-700 placeholder:text-bark-300 focus:border-ember-300 focus:outline-none focus:ring-2 focus:ring-ember-100">{{ old('question') }}</textarea>
                        @error('question')
                            <p class="mt-1.5 text-[11.5px] font-medium text-red-600">{{ $message }}</p>
                        @enderror
                        <p id="ajukan-isi-error" class="mt-1.5 hidden text-[11.5px] font-medium text-red-600"></p>
                    </div>

                    {{-- Keterangan --}}
                    <div>
                        <label for="ajukan-keterangan" class="text-[12.5px] font-bold text-bark-700">Keterangan Tambahan</label>
                        <textarea id="ajukan-keterangan" name="keterangan" rows="3" placeholder="Bagian mana yang sudah kamu coba, atau langkah yang masih membingungkan…"
                                  class="mt-2 w-full rounded-xl border border-bark-200 bg-white px-4 py-3 text-[13px] leading-relaxed text-bark-700 placeholder:text-bark-300 focus:border-ember-300 focus:outline-none focus:ring-2 focus:ring-ember-100">{{ old('keterangan') }}</textarea>
                    </div>

                    {{-- Unggah foto --}}
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="text-[12.5px] font-bold text-bark-700">Unggah Foto Soal <span class="font-medium text-bark-400">(Opsional)</span></p>
                            <span class="text-[11px] text-bark-400">Format JPG, PNG, PDF (Maksimal 2 MB per berkas, maks 2 berkas)</span>
                        </div>
                        <div class="mt-2 rounded-xl border-2 border-dashed {{ $errors->has('files') || $errors->has('files.*') ? 'border-red-400' : 'border-bark-200' }} px-4 py-4 text-center transition" data-ajukan-dropzone>
                            @include('layouts.partials.icon', ['name' => 'image', 'class' => 'mx-auto h-6 w-6 text-bark-300'])
                            <p class="mt-2 text-[12px] text-bark-400">Tarik &amp; letakkan foto soal di sini atau klik dari berkas dan perangkat</p>
                            <input type="file" name="files[]" id="ajukan-files" multiple
                                   class="hidden" accept=".jpg,.jpeg,.png,.pdf">
                            <button type="button" class="mt-3 inline-flex items-center gap-1.5 rounded-lg border border-bark-200 bg-white px-3 py-2 text-[12px] font-semibold text-bark-600 transition hover:bg-bark-50">
                                @include('layouts.partials.icon', ['name' => 'download', 'class' => 'h-3.5 w-3.5 rotate-180'])
                                Pilih Foto
                            </button>
                            <div id="ajukan-file-list" class="mt-3 flex flex-wrap gap-2"></div>
                        </div>
                        @error('files')
                            <p class="mt-1.5 text-[11.5px] font-medium text-red-600">{{ $message }}</p>
                        @enderror
                        @error('files.*')
                            <p class="mt-1.5 text-[11.5px] font-medium text-red-600">{{ $message }}</p>
                        @enderror
                        <p id="ajukan-file-error" class="mt-1.5 hidden text-[11.5px] font-medium text-red-600"></p>
                    </div>

                    {{-- Pemberitahuan --}}
                    <div class="flex items-start gap-2.5 rounded-xl bg-ember-50 px-4 py-3">
                        @include('layouts.partials.icon', ['name' => 'info', 'class' => 'mt-0.5 h-4 w-4 shrink-0 text-ember-500'])
                        <p class="text-[11.5px] leading-relaxed text-bark-500">
                            <span class="font-bold text-bark-700">Balasan rata-rata &lt; 1 jam</span> pada jam aktif belajar (08.00–20.00 WIB). Pertanyaanmu akan muncul di tab "Menunggu" sampai tentor menjawab.
                        </p>
                    </div>
                </div>

                {{-- Footer --}}
                <footer class="flex items-center justify-end gap-2 border-t border-bark-100 bg-bark-50/60 px-6 py-4">
                    <button type="button" data-ajukan-close class="rounded-lg px-4 py-2.5 text-[12.5px] font-bold text-bark-400 transition hover:bg-bark-100">
                        Batal
                    </button>
                    <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-ember-500 px-4 py-2.5 text-[12.5px] font-bold text-white shadow-sm transition hover:bg-ember-600">
                        @include('layouts.partials.icon', ['name' => 'send', 'class' => 'h-3.5 w-3.5'])
                        Kirim Pertanyaan
                    </button>
                </footer>
            </form>
        </div>
    </div>
</div>

<script>
(() => {
    const modal = document.getElementById('qualifix-ajukan-modal');
    const form = modal?.querySelector('[data-ajukan-form]');
    const subjectInput = document.getElementById('ajukan-subject-id');
    const judulInput = document.getElementById('ajukan-judul');
    const isiInput = document.getElementById('ajukan-isi');
    const dropzone = modal?.querySelector('[data-ajukan-dropzone]');
    const fileInput = document.getElementById('ajukan-files');
    const fileList = document.getElementById('ajukan-file-list');
    const subjectError = document.getElementById('ajukan-subject-error');
    const judulError = document.getElementById('ajukan-judul-error');
    const isiError = document.getElementById('ajukan-isi-error');
    const fileError = document.getElementById('ajukan-file-error');

    const MAX_FILES = 2;
    const MAX_FILE_BYTES = 2 * 1024 * 1024;
    const ALLOWED_EXTS = ['jpg', 'jpeg', 'png', 'pdf'];
    let selectedFiles = [];
    let lastTrigger = null;

    if (modal && !modal.classList.contains('hidden')) {
        document.body.style.overflow = 'hidden';
    }

    const setError = (el, message) => {
        if (!el) return;
        if (message) {
            el.textContent = message;
            el.classList.remove('hidden');
        } else {
            el.textContent = '';
            el.classList.add('hidden');
        }
    };

    const syncFileInput = () => {
        if (!fileInput || typeof DataTransfer === 'undefined') return;
        const dt = new DataTransfer();
        selectedFiles.forEach((file) => dt.items.add(file));
        fileInput.files = dt.files;
    };

    const renderFiles = () => {
        if (!fileList) return;
        fileList.innerHTML = '';
        selectedFiles.forEach((file, index) => {
            const tag = document.createElement('span');
            tag.className = 'inline-flex items-center gap-1.5 rounded-md border border-bark-200 bg-bark-50 px-2.5 py-1.5 text-[11px] font-medium text-bark-700';

            const label = document.createElement('span');
            label.textContent = file.name + ' (' + Math.max(1, Math.round(file.size / 1024)) + ' KB)';

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.setAttribute('data-ajukan-remove-file', String(index));
            removeBtn.setAttribute('aria-label', 'Hapus ' + file.name);
            removeBtn.className = 'ml-0.5 rounded px-1 text-bark-400 transition hover:bg-bark-200 hover:text-bark-800';
            removeBtn.textContent = '×';

            tag.appendChild(label);
            tag.appendChild(removeBtn);
            fileList.appendChild(tag);
        });
    };

    const addFiles = (incoming) => {
        const errors = [];
        Array.from(incoming).forEach((file) => {
            const ext = (file.name.split('.').pop() || '').toLowerCase();
            if (!ALLOWED_EXTS.includes(ext)) {
                errors.push(`Format "${file.name}" tidak didukung (harus JPG, PNG, atau PDF).`);
                return;
            }
            if (file.size > MAX_FILE_BYTES) {
                errors.push(`Ukuran "${file.name}" melebihi batas maksimal 2 MB.`);
                return;
            }
            const duplicate = selectedFiles.some(
                (existing) => existing.name === file.name && existing.size === file.size && existing.lastModified === file.lastModified
            );
            if (duplicate) return;

            if (selectedFiles.length >= MAX_FILES) {
                errors.push(`Maksimal ${MAX_FILES} berkas lampiran.`);
                return;
            }
            selectedFiles.push(file);
        });

        syncFileInput();
        renderFiles();
        setError(fileError, errors[0] || '');
    };

    const open = (trigger) => {
        lastTrigger = trigger;
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        modal.focus();
    };

    const close = () => {
        if (modal.classList.contains('hidden')) return;
        modal.classList.add('hidden');
        document.body.style.overflow = '';
        if (lastTrigger) lastTrigger.focus();
    };

    document.addEventListener('click', (e) => {
        if (e.target.closest('[data-qualifix-ajukan-open]')) {
            open(e.target.closest('[data-qualifix-ajukan-open]'));
            return;
        }
        if (e.target.closest('[data-ajukan-close]')) {
            close();
            return;
        }
        const removeBtn = e.target.closest('[data-ajukan-remove-file]');
        if (removeBtn) {
            e.stopPropagation();
            const index = Number(removeBtn.getAttribute('data-ajukan-remove-file'));
            selectedFiles.splice(index, 1);
            syncFileInput();
            renderFiles();
            setError(fileError, '');
            return;
        }
        const option = e.target.closest('[data-ajukan-option]');
        if (option) {
            const subjectId = option.getAttribute('data-subject-id');
            modal.querySelectorAll('[data-ajukan-option]').forEach((btn) => {
                const selected = btn === option;
                btn.setAttribute('aria-checked', selected ? 'true' : 'false');
                btn.classList.toggle('border-ember-300', selected);
                btn.classList.toggle('bg-ember-50', selected);
                btn.classList.toggle('text-ember-700', selected);
                btn.classList.toggle('border-bark-200', !selected);
                btn.classList.toggle('bg-white', !selected);
                btn.classList.toggle('text-bark-500', !selected);
            });
            if (subjectInput) subjectInput.value = subjectId;
            setError(subjectError, '');
            return;
        }
        if (e.target !== fileInput && e.target.closest('[data-ajukan-dropzone]') && !e.target.closest('#ajukan-file-list') && fileInput) {
            fileInput.click();
            return;
        }
    });

    if (fileInput) {
        fileInput.addEventListener('change', () => {
            if (fileInput.files && fileInput.files.length > 0) {
                addFiles(fileInput.files);
            }
        });
    }

    if (dropzone) {
        dropzone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropzone.classList.add('border-ember-300', 'bg-ember-50/40');
        });
        dropzone.addEventListener('dragleave', () => {
            dropzone.classList.remove('border-ember-300', 'bg-ember-50/40');
        });
        dropzone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropzone.classList.remove('border-ember-300', 'bg-ember-50/40');
            if (e.dataTransfer?.files?.length) {
                addFiles(e.dataTransfer.files);
            }
        });
    }

    if (form) {
        form.setAttribute('novalidate', 'novalidate');
        form.addEventListener('submit', (e) => {
            let valid = true;
            let firstInvalid = null;

            setError(subjectError, '');
            setError(judulError, '');
            setError(isiError, '');

            if (!subjectInput?.value) {
                setError(subjectError, 'Mata pelajaran harus dipilih.');
                valid = false;
            }
            if (!judulInput?.value.trim()) {
                setError(judulError, 'Judul soal harus diisi.');
                valid = false;
                firstInvalid = firstInvalid || judulInput;
            }
            if (!isiInput?.value.trim()) {
                setError(isiError, 'Isi soal atau pertanyaan harus diisi.');
                valid = false;
                firstInvalid = firstInvalid || isiInput;
            }
            if (selectedFiles.length > MAX_FILES) {
                setError(fileError, `Maksimal ${MAX_FILES} berkas lampiran.`);
                valid = false;
            }
            const oversized = selectedFiles.find((file) => file.size > MAX_FILE_BYTES);
            if (oversized) {
                setError(fileError, `Ukuran "${oversized.name}" melebihi batas maksimal 2 MB.`);
                valid = false;
            }

            if (!valid) {
                e.preventDefault();
                if (firstInvalid) firstInvalid.focus();
            }
        });
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') close();
    });
})();
</script>
