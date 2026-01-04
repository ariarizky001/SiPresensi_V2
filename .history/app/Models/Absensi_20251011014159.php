<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Absensi extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'absensi';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'tanggal',
        'jam_masuk',
        'jam_pulang',
        'status',
        'lokasi_masuk',
        'lokasi_pulang',
        'keterangan',
        'foto_masuk',
        'foto_pulang',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'tanggal' => 'date',
        'jam_masuk' => 'datetime',
        'jam_pulang' => 'datetime',
    ];

    protected $appends = ['foto_masuk_url', 'foto_pulang_url'];

    public function getFotoMasukUrlAttribute()
    {
        return $this->foto_masuk ? asset($this->foto_masuk) : null;
    }

    public function getFotoPulangUrlAttribute()
    {
        return $this->foto_pulang ? asset($this->foto_pulang) : null;
    }

    /**
     * Get the user that owns the attendance record.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the jamkerja that is associated with this attendance.
     */
    public function jamkerja()
    {
        // Get the day name in lowercase English (monday, tuesday, etc.)
        $tanggalStr = $this->tanggal instanceof Carbon ? $this->tanggal : Carbon::parse($this->tanggal);
        $dayName = strtolower($tanggalStr->format('l'));

        // Find the applicable jam kerja record
        $jamKerja = JamKerja::where(function($query) use ($dayName) {
            $query->where('hari', $dayName)
                  ->orWhere('hari', 'semua');
        })->first();

        return $jamKerja;
    }

    /**
     * Determine attendance status based on check-in time
     * Status rules:
     * - Hadir: Absen tepat waktu atau dalam toleransi 30 menit
     * - Terlambat: Absen lebih dari 30 menit dari jam masuk
     * - Alpha: Tidak ada absen masuk
     */
    public function determineStatus()
    {
        if (!$this->jam_masuk) {
            return 'alpha';
        }

        $jamKerja = $this->jamkerja();

        if (!$jamKerja) {
            return $this->status; // Keep existing status if no schedule found
        }

        // Parse jam masuk yang dijadwalkan
        $tanggalStr = $this->tanggal instanceof Carbon ? $this->tanggal->format('Y-m-d') : $this->tanggal;
        $jamMasukJadwal = Carbon::parse($tanggalStr . ' ' . $jamKerja->jam_masuk);
        
        // Toleransi keterlambatan 30 menit
        $toleransiMenit = 30;
        $batasJamMasuk = $jamMasukJadwal->copy()->addMinutes($toleransiMenit);

        // Parse jam masuk aktual pegawai
        $jamMasukAktual = Carbon::parse($tanggalStr . ' ' . $this->jam_masuk->format('H:i:s'));

        // Hitung selisih waktu dalam menit
        $selisihMenit = $jamMasukAktual->diffInMinutes($jamMasukJadwal, false);

        // Tentukan status berdasarkan waktu absen
        if ($jamMasukAktual->lte($jamMasukJadwal)) {
            // Absen tepat waktu atau lebih awal
            return 'hadir';
        } elseif ($jamMasukAktual->lte($batasJamMasuk)) {
            // Absen dalam toleransi 30 menit
            return 'hadir';
        } else {
            // Absen terlambat lebih dari 30 menit
            return 'terlambat';
        }
    }

    /**
     * Get detailed attendance status with calculation
     */
    public function getDetailedStatus()
    {
        if (!$this->jam_masuk) {
            return [
                'status' => 'alpha',
                'selisih_menit' => 0,
                'keterangan' => 'Tidak ada absen masuk',
                'jam_jadwal' => null,
                'jam_aktual' => null,
                'batas_toleransi' => null
            ];
        }

        $jamKerja = $this->jamkerja();

        if (!$jamKerja) {
            return [
                'status' => $this->status,
                'selisih_menit' => 0,
                'keterangan' => 'Tidak ada jadwal kerja untuk hari ini',
                'jam_jadwal' => null,
                'jam_aktual' => $this->jam_masuk->format('H:i:s'),
                'batas_toleransi' => null
            ];
        }

        // Parse jam masuk yang dijadwalkan
        $tanggalStr = $this->tanggal instanceof Carbon ? $this->tanggal->format('Y-m-d') : $this->tanggal;
        $jamMasukJadwal = Carbon::parse($tanggalStr . ' ' . $jamKerja->jam_masuk);
        
        // Toleransi keterlambatan 30 menit
        $toleransiMenit = 30;
        $batasJamMasuk = $jamMasukJadwal->copy()->addMinutes($toleransiMenit);

        // Parse jam masuk aktual pegawai
        $jamMasukAktual = Carbon::parse($tanggalStr . ' ' . $this->jam_masuk->format('H:i:s'));

        // Hitung selisih waktu dalam menit
        $selisihMenit = $jamMasukAktual->diffInMinutes($jamMasukJadwal, false);

        // Tentukan status dan keterangan
        if ($jamMasukAktual->lte($jamMasukJadwal)) {
            $status = 'hadir';
            $keterangan = 'Tepat waktu';
        } elseif ($jamMasukAktual->lte($batasJamMasuk)) {
            $status = 'hadir';
            $keterangan = 'Masih dalam toleransi (' . abs($selisihMenit) . ' menit terlambat)';
        } else {
            $status = 'terlambat';
            $keterangan = 'Terlambat ' . abs($selisihMenit) . ' menit';
        }

        return [
            'status' => $status,
            'selisih_menit' => $selisihMenit,
            'keterangan' => $keterangan,
            'jam_jadwal' => $jamMasukJadwal->format('H:i:s'),
            'jam_aktual' => $jamMasukAktual->format('H:i:s'),
            'batas_toleransi' => $batasJamMasuk->format('H:i:s'),
            'toleransi_menit' => $toleransiMenit
        ];
    }

    /**
     * Override the save method to automatically set status
     */
    public function save(array $options = [])
    {
        // Only update status if jam_masuk is being set/updated AND status is not already set to leave status
        if ($this->isDirty('jam_masuk') && !in_array($this->status, ['sakit', 'izin', 'cuti'])) {
            $this->status = $this->determineStatus();
        }

        return parent::save($options);
    }
}
