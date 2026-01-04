<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lokasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LokasiController extends Controller
{
    /**
     * Get all active locations
     */
    public function index()
    {
        $lokasi = Lokasi::where('digunakan', true)->get();

        return response()->json([
            'message' => 'Berhasil mengambil data lokasi',
            'data' => $lokasi
        ]);
    }

    /**
     * Get all locations (active and inactive)
     */
    public function all()
    {
        $lokasi = Lokasi::all();

        return response()->json([
            'message' => 'Berhasil mengambil semua data lokasi',
            'data' => $lokasi
        ]);
    }

    /**
     * Get a specific location
     */
    public function show($id)
    {
        $lokasi = Lokasi::find($id);

        if (!$lokasi) {
            return response()->json([
                'message' => 'Lokasi tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'message' => 'Berhasil mengambil detail lokasi',
            'data' => $lokasi
        ]);
    }

    /**
     * Validate location for attendance (Pre-check)
     * Mobile → Kirim koordinat ke /lokasi/validate
     * Backend → Hitung jarak, cek radius 100m
     * Backend → Kirim response within_radius: true/false
     */
    public function validate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'latitude' => 'required|numeric|min:-90|max:90',
            'longitude' => 'required|numeric|min:-180|max:180',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Koordinat tidak valid',
                'errors' => $validator->errors()
            ], 422);
        }

        $userLat = $request->latitude;
        $userLng = $request->longitude;
        $radius = 100; // Fixed radius 100 meters

        $activeLocations = Lokasi::where('digunakan', true)->get();
        $withinRadius = false;
        $nearestLocation = null;
        $shortestDistance = PHP_FLOAT_MAX;

        foreach ($activeLocations as $location) {
            $distance = $this->calculateDistance(
                $userLat,
                $userLng,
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

        return response()->json([
            'message' => $withinRadius ? 'Lokasi valid untuk absensi' : 'Lokasi di luar area yang diizinkan',
            'within_radius' => $withinRadius,
            'nearest_location' => $nearestLocation ? [
                'id' => $nearestLocation->id,
                'nama' => $nearestLocation->nama,
                'alamat' => $nearestLocation->alamat
            ] : null,
            'distance' => $withinRadius ? round($shortestDistance, 2) : null,
            'radius' => $radius,
            'timestamp' => now()->toISOString()
        ]);
    }

    /**
     * Check if coordinates are within allowed radius of any active location
     */
    public function checkLocation(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'radius' => 'sometimes|numeric|min:1|max:1000' // radius in meters, default will be set below
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $userLat = $request->latitude;
        $userLng = $request->longitude;
        $radius = $request->radius ?? 100; // Default radius 100 meters

        $activeLocations = Lokasi::where('digunakan', true)->get();
        $withinRange = false;
        $nearestLocation = null;
        $shortestDistance = PHP_FLOAT_MAX;

        foreach ($activeLocations as $location) {
            $distance = $this->calculateDistance(
                $userLat,
                $userLng,
                $location->latitude,
                $location->longitude
            );

            if ($distance <= $radius) {
                $withinRange = true;
                if ($distance < $shortestDistance) {
                    $shortestDistance = $distance;
                    $nearestLocation = $location;
                }
            }
        }

        return response()->json([
            'message' => $withinRange ? 'Lokasi valid untuk absensi' : 'Lokasi di luar area yang diizinkan',
            'is_valid' => $withinRange,
            'nearest_location' => $nearestLocation,
            'distance' => round($shortestDistance, 2),
            'radius' => $radius
        ]);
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

        return $earthRadius * $c;;
    }
}
