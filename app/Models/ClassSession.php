<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class ClassSession extends Model
{
    use HasFactory;

    protected $table = 'class_sessions';

    protected $fillable = [
        'schedule_rule_id',
        'class_group_id',
        'subject_id',
        'staff_id',
        'room_id',
        'study_shift_id',
        'session_date',
        'start_time',
        'end_time',
        'topic',
        'status',
    ];

    public function scheduleRule()
    {
        return $this->belongsTo(ScheduleRule::class, 'schedule_rule_id');
    }

    public function classGroup()
    {
        return $this->belongsTo(ClassGroup::class, 'class_group_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function staff()
    {
        return $this->belongsTo(StaffProfile::class, 'staff_id');
    }

    public function room()
    {
        return $this->belongsTo(Room::class, 'room_id');
    }

    public function studyShift()
    {
        return $this->belongsTo(StudyShift::class, 'study_shift_id');
    }

    public function attendance()
    {
        return $this->hasMany(StudentAttendance::class);
    }

    public function tutorAttendance()
    {
        return $this->hasMany(TutorAttendance::class);
    }

    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('session_date', today());
    }

    /**
     * Tanggal sesi sebagai objek Carbon.
     *
     * Kolom session_date disimpan sebagai teks Y-m-d, jadi parsing dilakukan
     * di satu tempat agar formatnya konsisten di view dan service.
     */
    public function getTanggalAttribute(): Carbon
    {
        return Carbon::parse($this->session_date)->startOfDay();
    }

    /**
     * Status sesi yang memperhitungkan tanggal yang sudah lewat.
     *
     * Sesi yang tanggalnya sudah lewat ditampilkan sebagai "selesai" tanpa
     * perlu mengubah kolom status, sehingga riwayat tetap konsisten walaupun
     * tidak ada proses Closure yang berjalan setiap hari.
     */
    public function getStatusEfektifAttribute(): string
    {
        if ($this->status === 'terjadwal' && $this->tanggal->isPast()) {
            return 'selesai';
        }

        return $this->status;
    }

    /**
     * Apakah waktu saat ini berada pada jam pembelajaran sesi ini.
     */
    public function isDuringClassHours(): bool
    {
        if (! $this->tanggal->isToday()) {
            return false;
        }

        if (! $this->start_time || ! $this->end_time) {
            return true;
        }

        $mulai = Carbon::parse($this->session_date)->setTimeFromTimeString((string) $this->start_time);
        $selesai = Carbon::parse($this->session_date)->setTimeFromTimeString((string) $this->end_time);

        return now()->between($mulai, $selesai);
    }

    /**
     * Apakah pengisian absensi siswa masih dalam jendela H+1.
     *
     * Absensi untuk sesi tanggal tertentu bisa diisi sampai
     * hari berikutnya pukul 23.59 WIB.
     */
    public function isWithinAbsensiWindow(): bool
    {
        $batas = $this->tanggal->copy()->addDay()->setTime(23, 59, 59);

        return now()->lessThanOrEqualTo($batas);
    }
}
