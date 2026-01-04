<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\JamKerja;
use App\Models\Lokasi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AbsensiController extends Controller
{
    /**
     * Validate attendance and determine status
     * Updated with 30-minute tolerance rule
     *
     * @param Carbon $waktuAbsen
     * @return array
     */
    private function validateAttendance($waktuAbsen)
    {
        // Get current day name in Indonesian
        $dayNames = [
            'Sunday' => 'minggu',
            'Monday' => 'senin',
            'Tuesday' => 'selasa',
            'Wednesday' => 'rabu',
            'Thursday' => 'kamis',
            'Friday' => 'jumat',
            'Saturday' => 'sabtu'
        ];
        $dayName = $dayNames[$waktuAbsen->format('l')] ?? strtolower($waktuAbsen->format('l'));

        // Find applicable working hours that are active
        $jamKerja = JamKerja::where('status', 'Aktif')
            ->where(function($query) use ($dayName) {
                $query->where('hari', $dayName)
                      ->orWhere('hari', 'semua');
            })->first();

        if (!$jamKerja) {
            // Try to find any active schedule
            $jamKerja = JamKerja::where('status', 'Aktif')
                               ->where('hari', 'semua')
                               ->first();

            if (!$jamKerja) {
                return [
                    'status' => 'hadir',
                    'selisih' => 0,
                    'keterangan' => 'Tidak ada jadwal kerja yang aktif untuk hari ini'
                ];
            }
        }

        try {
            // Parse scheduled check-in time safely
            $jamMasukStr = $jamKerja->jam_masuk;
            if ($jamMasukStr instanceof Carbon) {
                $jamMasukStr = $jamMasukStr->format('H:i:s');
            }

            $jamMasuk = Carbon::parse($waktuAbsen->format('Y-m-d') . ' ' . $jamMasukStr);

            // Fixed tolerance: 30 minutes for all attendance
            $toleransiMenit = 30;
            $batasJamMasuk = (clone $jamMasuk)->addMinutes($toleransiMenit);

            // Calculate time difference (positive = late, negative = early)
            $selisih = $waktuAbsen->diffInMinutes($jamMasuk, false);

            // Determine status based on new rules
            if ($waktuAbsen->lte($jamMasuk)) {
                // On time or early
                return [
                    'status' => 'hadir',
                    'selisih' => abs($selisih),
                    'keterangan' => 'Tepat waktu',
                    'jam_kerja' => [
                        'masuk' => $jamMasuk->format('H:i:s'),
                        'toleransi' => $toleransiMenit,
                        'batas_masuk' => $batasJamMasuk->format('H:i:s')
                    ]
                ];
            }
            // If within 30-minute tolerance period
            elseif ($waktuAbsen->lte($batasJamMasuk)) {
                return [
                    'status' => 'hadir',
                    'selisih' => abs($selisih),
                    'keterangan' => 'Masih dalam toleransi (' . abs($selisih) . ' menit terlambat)',
                    'jam_kerja' => [
                        'masuk' => $jamMasuk->format('H:i:s'),
                        'toleransi' => $toleransiMenit,
                        'batas_masuk' => $batasJamMasuk->format('H:i:s')
                    ]
                ];
            }
            // If late beyond tolerance
            else {
                return [
                    'status' => 'terlambat',
                    'selisih' => abs($selisih),
                    'keterangan' => 'Terlambat ' . abs($selisih) . ' menit',
                    'jam_kerja' => [
                        'masuk' => $jamMasuk->format('H:i:s'),
                        'toleransi' => $toleransiMenit,
                        'batas_masuk' => $batasJamMasuk->format('H:i:s')
                    ]
                ];
            }
        } catch (\Exception $e) {
            // If there's any error in date parsing, return a safe default
            return [
                'status' => 'hadir',
                'selisih' => 0,
                'keterangan' => 'Error: Format jam kerja tidak valid',
                'debug_info' => $e->getMessage()
            ];
        }
    }

    /**
     * Validate location for attendance (Final validation)
     */
    private function validateLocation($latitude, $longitude, $radius = 100)
    {
        $activeLocations = Lokasi::where('digunakan', true)->get();
        $withinRadius = false;
        $nearestLocation = null;
        $shortestDistance = PHP_FLOAT_MAX;

        foreach ($activeLocations as $location) {
            $distance = $this->calculateDistance(
                $latitude,
                $longitude,
                $location->latitude,
                $location->longitude
            );

            // Always track the nearest location
            if ($distance < $shortestDistance) {
                $shortestDistance = $distance;
                $nearestLocation = $location;
            }

            // Check if within radius
            if ($distance <= $radius) {
                $withinRadius = true;
            }
        }

        return [
            'within_radius' => $withinRadius,
            'nearest_location' => $nearestLocation,
            'distance' => $shortestDistance,
            'radius' => $radius
        ];
    }

    /**
     * Calculate distance between two points in meters using Haversine formula
     */
    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // Earth's radius in meters

        $lat1 = deg2rad($lat1);
        $lon1 = deg2rad($lon1);
        $lat2 = deg2rad($lat2);
        $lon2 = deg2rad($lon2);

        $latDelta = $lat2 - $lat1;
        $lonDelta = $lon2 - $lon1;

        $a = sin($latDelta / 2) * sin($latDelta / 2) +
            cos($lat1) * cos($lat2) *
            sin($lonDelta / 2) * sin($lonDelta / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    /**
     * Clock in - Record attendance with double location validation
     */
    public function clockIn(Request $request)
    {
        // Validate request
        $validator = Validator::make($request->all(), [
            'lokasi_masuk' => 'required|string',
            'latitude' => 'required|numeric|min:-90|max:90',
            'longitude' => 'required|numeric|min:-180|max:180',
            'foto_masuk' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Validasi gagal', 'errors' => $validator->errors()], 422);
        }

        // FINAL LOCATION VALIDATION - Double check security
        $locationValidation = $this->validateLocation(
            $request->latitude,
            $request->longitude
        );

        if (!$locationValidation['within_radius']) {
            return response()->json([
                'message' => 'Absensi ditolak: Lokasi di luar area yang diizinkan',
                'error' => 'LOCATION_OUT_OF_RANGE',
                'validation' => [
                    'within_radius' => false,
                    'distance' => round($locationValidation['distance'], 2),
                    'radius' => $locationValidation['radius']
                ]
            ], 403);
        }

        // Get authenticated user
        $user = Auth::user();
        $today = Carbon::now()->toDateString();

        // Check if already clocked in today
        $existingRecord = Absensi::where('user_id', $user->id)
                                  ->where('tanggal', $today)
                                  ->first();

        if ($existingRecord && $existingRecord->jam_masuk) {
            return response()->json(['message' => 'Anda sudah melakukan absen masuk hari ini'], 400);
        }

        // Handle photo upload
        $fotoMasukPath = null;
        if ($request->hasFile('foto_masuk')) {
            $foto = $request->file('foto_masuk');
            $fotoMasukPath = $foto->store('absensi-photos/masuk', 'public');
        }

        // Get current time and validate attendance
        $waktuAbsen = Carbon::now();
        $validationResult = $this->validateAttendance($waktuAbsen);

        // Create new attendance or update existing one
        if (!$existingRecord) {
            $absensi = new Absensi([
                'user_id' => $user->id,
                'tanggal' => $today,
                'jam_masuk' => $waktuAbsen->toTimeString(),
                'lokasi_masuk' => $request->lokasi_masuk,
                'status' => $validationResult['status'],
                'keterangan' => $validationResult['keterangan'],
                'foto_masuk' => $fotoMasukPath,
            ]);
            $absensi->save();
        } else {
            $existingRecord->jam_masuk = $waktuAbsen->toTimeString();
            $existingRecord->lokasi_masuk = $request->lokasi_masuk;
            $existingRecord->status = $validationResult['status'];
            $existingRecord->keterangan = $validationResult['keterangan'];
            $existingRecord->foto_masuk = $fotoMasukPath;
            $existingRecord->save();
        }

        return response()->json([
            'message' => 'Absen masuk berhasil',
            'data' => [
                'absensi' => $existingRecord ?? $absensi,
                'validation' => $validationResult
            ]
        ]);
    }

    /**
     * Clock out - Update attendance record
     */
    public function clockOut(Request $request)
    {
        // Validate request
        $validator = Validator::make($request->all(), [
            'lokasi_pulang' => 'required|string',
            'foto_pulang' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Validasi gagal', 'errors' => $validator->errors()], 422);
        }

        // Get authenticated user
        $user = Auth::user();
        $today = Carbon::now()->toDateString();

        // Find today's attendance record
        $absensi = Absensi::where('user_id', $user->id)
                          ->where('tanggal', $today)
                          ->first();

        if (!$absensi) {
            return response()->json(['message' => 'Anda belum melakukan absen masuk hari ini'], 400);
        }

        if ($absensi->jam_pulang) {
            return response()->json(['message' => 'Anda sudah melakukan absen pulang hari ini'], 400);
        }

        // Handle photo upload
        $fotoPulangPath = null;
        if ($request->hasFile('foto_pulang')) {
            $foto = $request->file('foto_pulang');
            $fotoPulangPath = $foto->store('absensi-photos/pulang', 'public');
        }

        // Update clock out time
        $absensi->jam_pulang = Carbon::now()->toTimeString();
        $absensi->lokasi_pulang = $request->lokasi_pulang;
        $absensi->foto_pulang = $fotoPulangPath;
        $absensi->save();

        return response()->json([
            'message' => 'Absen pulang berhasil',
            'data' => $absensi
        ]);
    }

    /**
     * Get today's attendance status
     */
    public function today()
    {
        $user = Auth::user();
        $today = Carbon::now()->toDateString();

        $absensi = Absensi::where('user_id', $user->id)
                          ->where('tanggal', $today)
                          ->first();

        // Get working hours for today
        if ($absensi) {
            $dayName = strtolower(Carbon::now()->format('l'));
            $jamKerja = JamKerja::where(function($query) use ($dayName) {
                $query->where('hari', $dayName)
                      ->orWhere('hari', 'semua');
            })->first();

            if ($jamKerja) {
                $absensi->jadwal_masuk = $jamKerja->jam_masuk;
                $absensi->jadwal_pulang = $jamKerja->jam_pulang;
                $absensi->toleransi = 30; // Fixed tolerance
            }

            // Add detailed status information
            $absensi->detailed_status = $absensi->getDetailedStatus();
        }

        return response()->json([
            'message' => 'Berhasil mengambil data absensi hari ini',
            'data' => $absensi
        ]);
    }

    /**
     * Get detailed attendance status for a specific date
     */
    public function getDetailedStatus(Request $request)
    {
        $user = Auth::user();
        $date = $request->get('date', Carbon::now()->toDateString());

        $absensi = Absensi::where('user_id', $user->id)
                          ->where('tanggal', $date)
                          ->first();

        if (!$absensi) {
            return response()->json([
                'message' => 'Tidak ada data absensi untuk tanggal tersebut',
                'data' => null
            ], 404);
        }

        $detailedStatus = $absensi->getDetailedStatus();

        return response()->json([
            'message' => 'Berhasil mengambil detail status absensi',
            'data' => [
                'absensi' => $absensi,
                'detailed_status' => $detailedStatus
            ]
        ]);
    }

    /**
     * Get attendance history for the current user
     */
    public function history(Request $request)
    {
        $user = Auth::user();
        $limit = $request->get('limit', 30);

        $history = Absensi::where('user_id', $user->id)
                          ->orderBy('tanggal', 'desc')
                          ->limit($limit)
                          ->get();

        // Add validation details for each record
        $history->each(function($record) {
            if ($record->jam_masuk) {
                try {
                    // Create a Carbon instance from the record's date
                    $tanggal = Carbon::parse($record->tanggal);

                    // Parse the time separately
                    $jamMasuk = Carbon::parse($record->jam_masuk)->format('H:i:s');

                    // Combine date and time properly
                    $waktuAbsen = Carbon::parse($tanggal->format('Y-m-d') . ' ' . $jamMasuk);

                    $record->validation_details = $this->validateAttendance($waktuAbsen);
                } catch (\Exception $e) {
                    $record->validation_details = [
                        'status' => $record->status,
                        'selisih' => 0,
                        'keterangan' => 'Error: Format waktu tidak valid'
                    ];
                }
            }
        });

        return response()->json([
            'message' => 'Berhasil mengambil riwayat absensi',
            'data' => $history
        ]);
    }

    /**
     * Get monthly attendance summary
     */
    public function monthlySummary(Request $request)
    {
        $user = Auth::user();
        $year = $request->get('year', Carbon::now()->year);
        $month = $request->get('month', Carbon::now()->month);

        // Get attendance records for the month
        $records = Absensi::where('user_id', $user->id)
                          ->whereYear('tanggal', $year)
                          ->whereMonth('tanggal', $month)
                          ->orderBy('tanggal')
                          ->get();

        // Add validation details for each record
        $records->each(function($record) {
            if ($record->jam_masuk) {
                try {
                    // Create a Carbon instance from the record's date
                    $tanggal = Carbon::parse($record->tanggal);

                    // Parse the time separately
                    $jamMasuk = Carbon::parse($record->jam_masuk)->format('H:i:s');

                    // Combine date and time properly
                    $waktuAbsen = Carbon::parse($tanggal->format('Y-m-d') . ' ' . $jamMasuk);

                    $record->validation_details = $this->validateAttendance($waktuAbsen);
                } catch (\Exception $e) {
                    $record->validation_details = [
                        'status' => $record->status,
                        'selisih' => 0,
                        'keterangan' => 'Error: Format waktu tidak valid'
                    ];
                }
            }
        });

        // Calculate summary
        $summary = [
            'total_days' => $records->count(),
            'present' => $records->where('status', 'hadir')->count(),
            'late' => $records->where('status', 'terlambat')->count(),
            'sick' => $records->where('status', 'sakit')->count(),
            'leave' => $records->where('status', 'izin')->count() + $records->where('status', 'cuti')->count(),
            'absent' => $records->where('status', 'alpha')->count(),
            'month' => $month,
            'year' => $year,
            'total_late_minutes' => $records->where('status', 'terlambat')
                                          ->sum(function($record) {
                                              return $record->validation_details['selisih'] ?? 0;
                                          })
        ];

        return response()->json([
            'message' => 'Berhasil mengambil ringkasan absensi bulanan',
            'data' => [
                'summary' => $summary,
                'records' => $records
            ]
        ]);
    }
}
