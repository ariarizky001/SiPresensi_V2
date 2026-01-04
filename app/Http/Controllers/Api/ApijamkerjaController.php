<?php

namespace App\Http\Controllers\Api;

use App\Models\JamKerja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;

class ApijamkerjaController extends Controller
{
    /**
     * Display a listing of working hours.
     */
    public function index()
    {
        $jamKerja = JamKerja::all();
        return response()->json([
            'status' => 'success',
            'data' => $jamKerja
        ]);

        // return view("admin.jamkerja.index", ["jamkerja"=>$jamKerja]);
    }

    /**
     * Store a newly created working hours in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'hari' => 'required|string',
            'jam_masuk' => 'required|date_format:H:i:s',
            'jam_pulang' => 'required|date_format:H:i:s',
            'status' => 'required|string',
            'keterangan' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()
            ], 400);
        }

        $jamKerja = JamKerja::create($request->all());

        return response()->json([
            'status' => 'success',
            'data' => $jamKerja
        ], 201);
    }

    /**
     * Display the specified working hours.
     */
    public function show($id)
    {
        $jamKerja = JamKerja::find($id);

        if (!$jamKerja) {
            return response()->json([
                'status' => 'error',
                'message' => 'Jam kerja not found'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $jamKerja
        ]);
    }

    /**
     * Update the specified working hours in storage.
     */
    public function update(Request $request, $id)
    {
        $jamKerja = JamKerja::find($id);

        if (!$jamKerja) {
            return response()->json([
                'status' => 'error',
                'message' => 'Jam kerja not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'hari' => 'required|string',
            'jam_masuk' => 'required|date_format:H:i:s',
            'jam_pulang' => 'required|date_format:H:i:s',
            'status' => 'required|string',
            'keterangan' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()
            ], 400);
        }

        $jamKerja->update($request->all());

        return response()->json([
            'status' => 'success',
            'data' => $jamKerja
        ]);
    }

    /**
     * Remove the specified working hours from storage.
     */
    public function destroy($id)
    {
        $jamKerja = JamKerja::find($id);

        if (!$jamKerja) {
            return response()->json([
                'status' => 'error',
                'message' => 'Jam kerja not found'
            ], 404);
        }

        $jamKerja->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Jam kerja deleted successfully'
        ]);
    }

    /**
     * Get working hours for today
     */
    public function getToday()
    {
        $today = strtolower(date('l')); // Get current day name
        $jamKerja = JamKerja::where('hari', $today)
                            ->where('status', 'aktif')
                            ->first();

        if (!$jamKerja) {
            return response()->json([
                'status' => 'error',
                'message' => 'No working hours found for today'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $jamKerja
        ]);
    }
}
