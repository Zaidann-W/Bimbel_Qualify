@extends('layouts.main')

@section('title', 'Perbaiki Berkas Pendaftaran — Bimbel QUALIFY')
@section('meta_description', 'Upload ulang berkas pendaftaran untuk revisi.')

@section('content')
    <section class="relative overflow-hidden bg-cream py-24">
        <div class="relative mx-auto max-w-[1400px] px-6 lg:px-12">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-[13px] text-muted mb-8">
                <a href="{{ url('/') }}" class="hover:text-ink transition-colors">Beranda</a>
                @include('partials.icon', ['name' => 'chevron-right', 'size' => 14, 'class' => 'shrink-0 text-ink/35'])
                <a href="{{ route('cek.status') }}" class="hover:text-ink transition-colors">Cek Status</a>
                @include('partials.icon', ['name' => 'chevron-right', 'size' => 14, 'class' => 'shrink-0 text-ink/35'])
                <span class="font-semibold text-ink" aria-current="page">Perbaiki Berkas</span>
            </nav>

            <div class="max-w-[600px] mx-auto">
                <div class="bg-paper border border-line/60 rounded-[24px] p-8 sm:p-12 shadow-[0_10px_30px_-22px_rgba(42,26,14,0.35)]">
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-gold/10 text-bronze mb-6">
                        @include('partials.icon', ['name' => 'alert-circle', 'size' => 32, 'stroke' => 1.9])
                    </span>

                    <h2 class="text-[28px] sm:text-[32px] font-extrabold leading-tight text-ink mb-2">
                        Perbaiki Berkas Pendaftaran
                    </h2>

                    <p class="text-[16px] sm:text-[17px] leading-[1.75] text-muted mb-6">
                        Pendaftaran <span class="font-bold text-ink">{{ $application->registration_number }}</span>
                        perlu perbaikan berkas. Silakan perbarui berkas rapor yang perlu diperbaiki; berkas yang tidak diunggah ulang akan tetap menggunakan file sebelumnya.
                    </p>

                    <div class="rounded-xl border border-gold/30 bg-gold/10 p-4 mb-8 text-bronze">
                        <p class="text-[14px] leading-[1.7] font-semibold mb-2">
                            Alasan dari admin:
                        </p>
                        <p class="text-[13px] leading-[1.7]">
                            {{ $application->status_reason ?? 'Tidak ada catatan tambahan.' }}
                        </p>
                    </div>

                    <form action="{{ route('pendaftaran.update-documents', $application->registration_number) }}"
                          method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf

                        <?php /*  Data pribadi yang dapat diperbaiki wali */ ?>
                        <div class="space-y-6">
                            <h3 class="text-[15px] font-extrabold text-ink">Perbaiki Data Diri &amp; Orang Tua</h3>
                            <p class="text-[13px] text-muted">
                                Isi ulang field yang perlu diperbaiki. Kosongkan field yang tidak ingin diubah.
                            </p>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                                <div>
                                    <label for="nama_lengkap" class="block text-[12px] font-bold text-ink mb-1.5">
                                        Nama Lengkap Siswa
                                    </label>
                                    <input type="text" name="nama_lengkap" id="nama_lengkap"
                                           value="{{ old('nama_lengkap', $application->full_name) }}"
                                           class="w-full rounded-lg border border-line bg-sand px-3 py-2 text-[13px] text-ink focus:ring-2 focus:ring-gold focus:border-gold outline-none">
                                </div>

                                <div>
                                    <label for="tanggal_lahir" class="block text-[12px] font-bold text-ink mb-1.5">
                                        Tanggal Lahir
                                    </label>
                                    <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                                           value="{{ old('tanggal_lahir', $application->birth_date?->format('Y-m-d')) }}"
                                           class="w-full rounded-lg border border-line bg-sand px-3 py-2 text-[13px] text-ink focus:ring-2 focus:ring-gold focus:border-gold outline-none">
                                </div>

                                <div>
                                    <label for="asal_sekolah" class="block text-[12px] font-bold text-ink mb-1.5">
                                        Asal Sekolah
                                    </label>
                                    <input type="text" name="asal_sekolah" id="asal_sekolah"
                                           value="{{ old('asal_sekolah', $application->school_name) }}"
                                           class="w-full rounded-lg border border-line bg-sand px-3 py-2 text-[13px] text-ink focus:ring-2 focus:ring-gold focus:border-gold outline-none">
                                </div>

                                <div>
                                    <label for="wa_siswa" class="block text-[12px] font-bold text-ink mb-1.5">
                                        No. WA Siswa
                                    </label>
                                    <input type="text" name="wa_siswa" id="wa_siswa"
                                           value="{{ old('wa_siswa', $application->phone_wa) }}"
                                           placeholder="081234567890"
                                           class="w-full rounded-lg border border-line bg-sand px-3 py-2 text-[13px] text-ink focus:ring-2 focus:ring-gold focus:border-gold outline-none">
                                </div>

                                <div>
                                    <label for="email" class="block text-[12px] font-bold text-ink mb-1.5">
                                        Email Wali
                                    </label>
                                    <input type="email" name="email" id="email"
                                           value="{{ old('email', $application->email) }}"
                                           class="w-full rounded-lg border border-line bg-sand px-3 py-2 text-[13px] text-ink focus:ring-2 focus:ring-gold focus:border-gold outline-none">
                                </div>

                                <div>
                                    <label for="alamat" class="block text-[12px] font-bold text-ink mb-1.5">
                                        Alamat Domisili
                                    </label>
                                    <textarea name="alamat" id="alamat" rows="2"
                                              class="w-full rounded-lg border border-line bg-sand px-3 py-2 text-[13px] text-ink focus:ring-2 focus:ring-gold focus:border-gold outline-none">{{ old('alamat', $application->address) }}</textarea>
                                </div>

                                <div>
                                    <label for="nama_wali" class="block text-[12px] font-bold text-ink mb-1.5">
                                        Nama Orang Tua / Wali
                                    </label>
                                    <input type="text" name="nama_wali" id="nama_wali"
                                           value="{{ old('nama_wali', $application->guardian_name) }}"
                                           class="w-full rounded-lg border border-line bg-sand px-3 py-2 text-[13px] text-ink focus:ring-2 focus:ring-gold focus:border-gold outline-none">
                                </div>

                                <div>
                                    <label for="wa_wali" class="block text-[12px] font-bold text-ink mb-1.5">
                                        No. WA Wali
                                    </label>
                                    <input type="text" name="wa_wali" id="wa_wali"
                                           value="{{ old('wa_wali', $application->guardian_phone) }}"
                                           placeholder="081234567891"
                                           class="w-full rounded-lg border border-line bg-sand px-3 py-2 text-[13px] text-ink focus:ring-2 focus:ring-gold focus:border-gold outline-none">
                                </div>

                            </div>
                        </div>

                        <div>
                            <label for="rapor_ganjil" class="block text-[13px] font-bold text-ink mb-2">
                                Rapor Semester Ganjil
                            </label>
                            @if ($raporGanjil?->file)
                                <p class="mb-2 text-[12px] text-muted">
                                    File saat ini: <span class="font-semibold text-ink">{{ $raporGanjil->file->original_name }}</span> (biarkan kosong jika tidak ingin mengganti)
                                </p>
                            @endif
                            <input
                                type="file"
                                name="rapor_ganjil"
                                id="rapor_ganjil"
                                accept=".pdf,.jpg,.jpeg,.png"
                                class="block w-full text-sm text-ink file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-gold file:text-bronze hover:file:bg-gold/80"
                            >
                            <p class="mt-1 text-[11px] text-muted">Format: PDF, JPG, JPEG, PNG. Maksimal 5MB.</p>
                        </div>

                        <div>
                            <label for="rapor_genap" class="block text-[13px] font-bold text-ink mb-2">
                                Rapor Semester Genap
                            </label>
                            @if ($raporGenap?->file)
                                <p class="mb-2 text-[12px] text-muted">
                                    File saat ini: <span class="font-semibold text-ink">{{ $raporGenap->file->original_name }}</span> (biarkan kosong jika tidak ingin mengganti)
                                </p>
                            @endif
                            <input
                                type="file"
                                name="rapor_genap"
                                id="rapor_genap"
                                accept=".pdf,.jpg,.jpeg,.png"
                                class="block w-full text-sm text-ink file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-gold file:text-bronze hover:file:bg-gold/80"
                            >
                            <p class="mt-1 text-[11px] text-muted">Format: PDF, JPG, JPEG, PNG. Maksimal 5MB.</p>
                        </div>

                        <div class="pt-4 flex items-center gap-3">
                            <a href="{{ route('cek-status.result', $application->registration_number) }}"
                               class="text-[14px] text-muted hover:text-ink underline">
                                Batal
                            </a>
                            <button type="submit"
                                    class="flex-1 inline-flex items-center justify-center gap-2 bg-espresso hover:bg-[#3a2515] text-paper font-bold text-[15px] px-6 py-3.5 rounded-xl transition-colors">
                                @include('partials.icon', ['name' => 'upload', 'size' => 16, 'class' => 'h-4 w-4'])
                                Upload Ulang Berkas
                            </button>
                        </div>
                    </form>

                    @if ($errors->any())
                        <div id="server-error" class="mt-6 p-4 rounded-xl bg-ember-50 border border-ember-100 text-ember-700">
                            <ul class="list-disc list-inside text-[13px]">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div id="client-error" class="mt-6 p-4 rounded-xl bg-ember-50 border border-ember-100 text-ember-700 hidden">
                        <ul class="list-disc list-inside text-[13px]"></ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        (function () {
            var form = document.querySelector('form[enctype="multipart/form-data"]');
            var maksUkuran = 5 * 1024 * 1024; // 5MB
            var kotakError = document.getElementById('client-error');
            var daftarError = kotakError ? kotakError.querySelector('ul') : null;

            if (!form || !kotakError || !daftarError) {
                return;
            }

            function tampilkanError(pesan) {
                daftarError.innerHTML = '<li>' + pesan + '</li>';
                kotakError.classList.remove('hidden');
            }

            function sembunyikanError() {
                kotakError.classList.add('hidden');
                daftarError.innerHTML = '';
            }

            var inputBerkas = form.querySelectorAll('input[type="file"]');

            inputBerkas.forEach(function (input) {
                input.addEventListener('change', function () {
                    var berkas = this.files[0];

                    if (!berkas) {
                        sembunyikanError();
                        return;
                    }

                    if (berkas.size > maksUkuran) {
                        this.value = '';
                        tampilkanError('Ukuran berkas maksimal 5MB. File "' + berkas.name + '" terlalu besar.');
                    } else {
                        sembunyikanError();
                    }
                });
            });

            form.addEventListener('submit', function (event) {
                for (var i = 0; i < inputBerkas.length; i++) {
                    var berkas = inputBerkas[i].files[0];

                    if (berkas && berkas.size > maksUkuran) {
                        event.preventDefault();
                        inputBerkas[i].focus();
                        tampilkanError('Ukuran berkas maksimal 5MB. File "' + berkas.name + '" terlalu besar.');
                        return;
                    }
                }

                sembunyikanError();
            });
        })();
    </script>
@endpush
