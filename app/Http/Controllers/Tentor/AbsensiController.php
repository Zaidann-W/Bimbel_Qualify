<?php

namespace App\Http\Controllers\Tentor;

use App\Http\Controllers\Controller;
use App\Models\ClassSession;
use App\Models\Enrollment;
use App\Models\StaffProfile;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\TutorAttendance;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class AbsensiController extends Controller
{
    /**
     * Toleransi keterlambatan check-in dalam menit.
     */
    private const TOLERANSI_TELAT = 15;

    /**
     * Rentang default daftar sesi, dalam hari sebelum dan sesudah hari ini.
     */
    private const RENTANG_HARIAN = 7;

    /**
     * Jumlah sesi per halaman pada daftar jadwal absensi.
     */
    private const SESI_PER_HALAMAN = 10;

    public function index(Request $request): View
    {
        $user = $request->user();
        $staffProfile = StaffProfile::where('user_id', $user->id)->first();

        if (! $staffProfile) {
            return view('tentor.absensi', [
                'sessions' => collect(),
                'students' => collect(),
                'attendances' => collect(),
                'session' => null,
                'staffProfile' => null,
                'kehadiran' => null,
                'dari' => Carbon::today()->subDays(self::RENTANG_HARIAN),
                'sampai' => Carbon::today()->addDays(self::RENTANG_HARIAN),
                'daftarSesi' => $this->daftarSesi(collect(), $request),
            ]);
        }

        [$dari, $sampai] = $this->rentangDariRequest($request);

        // Sesi milik tentor ini pada rentang tanggal aktif.
        $sessions = ClassSession::with(['classGroup', 'subject', 'room', 'studyShift', 'tutorAttendance'])
            ->where('staff_id', $staffProfile->id)
            ->whereBetween('session_date', [$dari->toDateString(), $sampai->toDateString()])
            ->where('status', '!=', 'dibatalkan')
            ->orderBy('session_date')
            ->orderBy('start_time')
            ->get();

        // Sesi yang dipilih tetap bisa dibuka walau di luar rentang aktif,
        // selama memang milik tentor ini.
        $session = null;
        $selectedSessionId = $request->query('session_id');

        if (! empty($selectedSessionId)) {
            $session = ClassSession::with(['classGroup', 'subject', 'room', 'studyShift', 'tutorAttendance'])
                ->where('staff_id', $staffProfile->id)
                ->find($selectedSessionId);
        }

        $session ??= $sessions->first();

        // Pastikan sesi aktif ada di daftar sesi agar bisa disorot di tabel
        if ($session && ! $sessions->contains('id', $session->id)) {
            $sessions->push($session);
            $sessions = $sessions->sortBy(['session_date', 'start_time'])->values();
        }

        $students = collect();
        $attendances = collect();

        if ($session) {
            // Ambil siswa yang terdaftar di class group ini
            $studentIds = Enrollment::where('class_group_id', $session->class_group_id)
                ->where('status', 'aktif')
                ->pluck('student_id');

            $students = Student::whereIn('id', $studentIds)
                ->orderBy('full_name')
                ->get(['id', 'full_name', 'nis', 'nisn', 'school_name']);

            // Ambil absensi yang sudah ada untuk sesi ini
            $attendances = StudentAttendance::where('class_session_id', $session->id)
                ->whereIn('student_id', $studentIds)
                ->get()
                ->keyBy('student_id');
        }

        $isSaved = $attendances->isNotEmpty();
        $isWithinAbsensiWindow = $session ? $session->isWithinAbsensiWindow() : false;

        return view('tentor.absensi', [
            'sessions' => $sessions,
            'daftarSesi' => $this->daftarSesi($sessions, $request),
            'session' => $session,
            'students' => $students,
            'attendances' => $attendances,
            'isSaved' => $isSaved,
            'isWithinAbsensiWindow' => $isWithinAbsensiWindow,
            'staffProfile' => $staffProfile,
            'dari' => $dari,
            'sampai' => $sampai,
            'kehadiran' => $session ? $session->tutorAttendance()->where('staff_id', $staffProfile->id)->first() : null,
        ]);
    }

    /**
     * Rentang tanggal daftar sesi dari query string.
     *
     * @return array{0: Carbon, 1: Carbon}
     */
    private function rentangDariRequest(Request $request): array
    {
        $dari = $this->tanggalDariQuery($request, 'dari') ?? Carbon::today()->subDays(self::RENTANG_HARIAN);
        $sampai = $this->tanggalDariQuery($request, 'sampai') ?? Carbon::today()->addDays(self::RENTANG_HARIAN);

        if ($dari->greaterThan($sampai)) {
            [$dari, $sampai] = [$sampai, $dari];
        }

        return [$dari->copy()->startOfDay(), $sampai->copy()->endOfDay()];
    }

    /**
     * Tanggal dari query string dengan format Y-m-d.
     */
    private function tanggalDariQuery(Request $request, string $key): ?Carbon
    {
        $nilai = $request->query($key);

        if (is_string($nilai) && Carbon::hasFormat($nilai, 'Y-m-d')) {
            return Carbon::parse($nilai);
        }

        return null;
    }

    /**
     * Daftar sesi terpaginasi beserta status kehadiran tentor.
     *
     * @param  Collection<int, ClassSession>  $sessions
     */
    private function daftarSesi(Collection $sessions, Request $request): LengthAwarePaginator
    {
        $baris = $this->barisSesi($sessions);
        $halaman = max(1, (int) $request->query('halaman_sesi', 1));

        return (new LengthAwarePaginator(
            items: array_slice($baris, ($halaman - 1) * self::SESI_PER_HALAMAN, self::SESI_PER_HALAMAN),
            total: count($baris),
            perPage: self::SESI_PER_HALAMAN,
            currentPage: $halaman,
            options: ['path' => route('tentor.absensi'), 'pageName' => 'halaman_sesi'],
        ))->withQueryString();
    }

    /**
     * Baris daftar sesi beserta status kehadiran tentor.
     *
     * @param  Collection<int, ClassSession>  $sessions
     * @return array<int, array<string, mixed>>
     */
    private function barisSesi(Collection $sessions): array
    {
        return $sessions->map(function (ClassSession $sesi) {
            $kehadiran = $sesi->tutorAttendance->first();
            $tanggal = $sesi->tanggal;

            [$label, $tone] = match (true) {
                $kehadiran !== null && $kehadiran->check_in_at !== null => ['Check-in '.$kehadiran->check_in_at->format('H.i'), 'bg-emerald-50 text-emerald-700'],
                $tanggal->isToday() => ['Siap Check-in', 'bg-amber-50 text-amber-700'],
                $tanggal->isPast() => ['Tidak Check-in', 'bg-rose-50 text-rose-700'],
                default => ['Akan datang', 'bg-bark-100 text-bark-600'],
            };

            return [
                'id' => $sesi->id,
                'tanggal' => $tanggal,
                'label_tanggal' => $tanggal->locale('id')->translatedFormat('l, d/m/Y'),
                'waktu' => substr((string) $sesi->start_time, 0, 5).' – '.substr((string) $sesi->end_time, 0, 5),
                'mapel' => $sesi->subject?->name ?? $sesi->topic ?? 'Mata Pelajaran',
                'rombel' => $sesi->classGroup?->code ?? 'Kelas',
                'ruang' => $sesi->room?->name ?? 'Tanpa ruang',
                'badge' => $label,
                'tone' => $tone,
                'bisa_check_in' => $tanggal->isToday(),
            ];
        })->values()->all();
    }

    /**
     * Catat check-in tentor pada satu sesi.
     *
     * Status otomatis "hadir" untuk check-in tepat waktu dan "terlambat" bila
     * dilakukan melewati 15 menit dari jam mulai sesi.
     */
    public function checkIn(Request $request)
    {
        $staffProfile = $this->staffProfile($request);

        if (! $staffProfile) {
            return back()->withErrors(['error' => 'Profil tentor tidak ditemukan.']);
        }

        $validated = $request->validate([
            'session_id' => ['required', 'exists:class_sessions,id'],
        ]);

        $session = ClassSession::findOrFail($validated['session_id']);

        if ($session->staff_id !== $staffProfile->id) {
            return back()->withErrors(['error' => 'Sesi ini bukan milik Anda.']);
        }

        $mulai = Carbon::parse($session->session_date)->setTimeFromTimeString($session->start_time);
        $terlambat = now()->greaterThan($mulai->copy()->addMinutes(self::TOLERANSI_TELAT));

        TutorAttendance::updateOrCreate(
            [
                'class_session_id' => $session->id,
                'staff_id' => $staffProfile->id,
            ],
            [
                'check_in_at' => now(),
                'status' => $terlambat ? 'terlambat' : 'hadir',
            ]
        );

        return back()->with('success', 'Check-in tercatat pukul '.now()->format('H:i').($terlambat ? ' (terlambat).' : '.'));
    }

    /**
     * Catat checkout tentor pada satu sesi.
     */
    public function checkOut(Request $request)
    {
        $staffProfile = $this->staffProfile($request);

        if (! $staffProfile) {
            return back()->withErrors(['error' => 'Profil tentor tidak ditemukan.']);
        }

        $validated = $request->validate([
            'session_id' => ['required', 'exists:class_sessions,id'],
        ]);

        $session = ClassSession::findOrFail($validated['session_id']);

        if ($session->staff_id !== $staffProfile->id) {
            return back()->withErrors(['error' => 'Sesi ini bukan milik Anda.']);
        }

        TutorAttendance::updateOrCreate(
            [
                'class_session_id' => $session->id,
                'staff_id' => $staffProfile->id,
            ],
            [
                'check_out_at' => now(),
                'status' => 'hadir',
            ]
        );

        return back()->with('success', 'Checkout tercatat pukul '.now()->format('H:i').'.');
    }

    /**
     * Profil staf milik user yang sedang login.
     */
    private function staffProfile(Request $request): ?StaffProfile
    {
        return StaffProfile::where('user_id', $request->user()->id)->first();
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $staffProfile = StaffProfile::where('user_id', $user->id)->first();

        if (! $staffProfile) {
            return back()->withErrors(['error' => 'Profil tentor tidak ditemukan.']);
        }

        $validated = $request->validate([
            'session_id' => 'required|exists:class_sessions,id',
            'attendances' => 'nullable|array',
            'attendances.*.student_id' => 'required|exists:students,id',
            'attendances.*.status' => 'required|in:hadir,izin,sakit,alpa',
            'attendances.*.arrived_at' => 'nullable|string',
            'attendances.*.note' => 'nullable|string',
        ]);

        $session = ClassSession::findOrFail($validated['session_id']);

        // Verify this session belongs to this tentor
        if ($session->staff_id !== $staffProfile->id) {
            return back()->withErrors(['error' => 'Anda tidak berhak menginput absensi untuk sesi ini.']);
        }

        // Batasi pengisian absensi dalam jendela H+1 (sampai hari berikutnya pukul 23.59 WIB)
        if (! $session->isWithinAbsensiWindow()) {
            $tanggal = $session->tanggal->locale('id')->translatedFormat('d M Y');

            return back()->withErrors([
                'error' => "Batas pengisian absensi untuk sesi {$tanggal} telah lewat (sampai hari berikutnya pukul 23.59 WIB).",
            ]);
        }

        $redirectParams = array_filter([
            'session_id' => $session->id,
            'dari' => $request->input('dari'),
            'sampai' => $request->input('sampai'),
        ]);

        if (empty($validated['attendances'])) {
            return redirect()->route('tentor.absensi', $redirectParams)
                ->with('info', 'Tidak ada data kehadiran siswa yang disimpan.');
        }

        foreach ($validated['attendances'] as $attendanceData) {
            $arrivedAt = null;
            if ($attendanceData['status'] === 'hadir' && ! empty($attendanceData['arrived_at'])) {
                try {
                    $arrivedAt = Carbon::parse($session->session_date.' '.$attendanceData['arrived_at']);
                } catch (\Throwable) {
                    $arrivedAt = null;
                }
            }

            StudentAttendance::updateOrCreate(
                [
                    'class_session_id' => $session->id,
                    'student_id' => $attendanceData['student_id'],
                ],
                [
                    'status' => $attendanceData['status'],
                    'arrived_at' => $arrivedAt,
                    'note' => $attendanceData['note'] ?? null,
                    'recorded_by' => $user->id,
                ]
            );
        }

        return redirect()->route('tentor.absensi', $redirectParams)
            ->with('success', 'Absensi berhasil disimpan.');
    }
}
