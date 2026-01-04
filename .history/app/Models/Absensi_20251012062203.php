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
        $dayName = strtolower(Carbon::parse($this->tanggal)->format('l'));

        // Find the applicable jam kerja record
        $jamKerja = JamKerja::where(function($query) use ($dayName) {
            $query->where('hari', $dayName)
                  ->orWhere('hari', 'semua');
        })->first();

        return $jamKerja;
    }

    /**
     * Determine attendance status based on check-in time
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

        $batasJamMasuk = Carbon::parse($this->tanggal->format('Y-m-d') . ' ' . $jamKerja->jam_masuk)
            ->addMinutes($jamKerja->toleransi ?? 0);

        if ($this->jam_masuk->lte($batasJamMasuk)) {
            return 'hadir';
        }

        return 'terlambat';
    }

    /**
     * Get detailed status information
     */
    public function getDetailedStatus()
    {
        // Check if this is a leave-related status (cuti, izin, sakit)
        if (in_array($this->status, ['cuti', 'izin', 'sakit'])) {
            return [
                'status' => $this->status,
                'selisih' => 0,
                'keterangan' => $this->keterangan ?: ucfirst($this->status) . ' - Auto-generated absensi'
            ];
        }

        if (!$this->jam_masuk) {
            return [
                'status' => 'alpha',
                'selisih' => 0,
                'keterangan' => 'Belum melakukan absen masuk'
            ];
        }

        $jamKerja = $this->jamkerja();

        if (!$jamKerja) {
            return [
                'status' => $this->status,
                'selisih' => 0,
                'keterangan' => 'Tidak ada jadwal kerja yang aktif untuk hari ini'
            ];
        }

        $batasJamMasuk = Carbon::parse($this->tanggal->format('Y-m-d') . ' ' . $jamKerja->jam_masuk)
            ->addMinutes($jamKerja->toleransi ?? 0);

        $selisih = $this->jam_masuk->diffInMinutes($batasJamMasuk, false);

        if ($this->jam_masuk->lte($batasJamMasuk)) {
            return [
                'status' => 'hadir',
                'selisih' => abs($selisih),
                'keterangan' => 'Hadir tepat waktu'
            ];
        }

        return [
            'status' => 'terlambat',
            'selisih' => abs($selisih),
            'keterangan' => 'Terlambat ' . abs($selisih) . ' menit'
        ];
    }

    /**
     * Override the save method to automatically set status
     */
    public function save(array $options = [])
    {
        // Only update status if jam_masuk is being set/updated AND status is not already set to leave status
        if ($this->isDirty('jam_masuk') && !in_array($this->status, ['cuti', 'izin', 'sakit'])) {
            $this->status = $this->determineStatus();
        }

        return parent::save($options);
    }
}
