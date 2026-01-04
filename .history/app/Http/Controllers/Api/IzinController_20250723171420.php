<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cuti;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class IzinController extends Controller
{
    /**
     * Submit a new leave request
     */
    public function submit(Request $request)
    {
        // Validate request
        $validator = Validator::make($request->all(), [
            'jenis_pengajuan' => 'required|string',
            'tanggal_pengajuan' => 'required|date',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date',
            'keterangan' => 'nullable|string',
            'bukti_file' => 'nullable|file|mimes:pdf|max:2048', // Max 2MB, PDF only
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Validasi gagal', 'errors' => $validator->errors()], 422);
        }

        // Get authenticated user
        $user = Auth::user();
        $userId = $user->getAuthIdentifier();

        // Set default dates using input() with defaults
        $tanggalPengajuan = $request->input('tanggal_pengajuan', date('Y-m-d'));
        $tanggalMulai = $request->input('tanggal_mulai', $tanggalPengajuan);
        $tanggalSelesai = $request->input('tanggal_selesai', $tanggalPengajuan);

        // Calculate number of days
        $startDate = Carbon::parse($tanggalMulai);
        $endDate = Carbon::parse($tanggalSelesai);
        $jumlah_hari = $endDate->diffInDays($startDate) + 1;

        try {
            // Handle file upload if provided
            $buktiFilePath = null;
            if ($request->hasFile('bukti_file')) {
                $file = $request->file('bukti_file');
                $fileName = time() . '_' . $user->name . '_bukti_cuti.' . $file->getClientOriginalExtension();
                $buktiFilePath = $file->storeAs('uploads/cuti', $fileName, 'public');
            }

            // Create new leave request
            $izin = new Cuti([
                'user_id' => $userId,
                'jenis_pengajuan' => $request->input('jenis_pengajuan', 'Izin'),
                'tanggal_pengajuan' => $tanggalPengajuan,
                'tanggal_mulai' => $tanggalMulai,
                'tanggal_selesai' => $tanggalSelesai,
                'jumlah_hari' => $jumlah_hari,
                'keterangan' => $request->input('keterangan'),
                'bukti_file' => $buktiFilePath,
                'status' => 'pending',
            ]);

            $izin->save();

            return response()->json([
                'message' => 'Pengajuan izin/cuti berhasil dibuat',
                'data' => $izin
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan saat membuat pengajuan',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all leave requests for current user
     */
    public function getAll()
    {
        $user = Auth::user();
        $userId = $user->getAuthIdentifier();

        $izin = Cuti::where('user_id', $userId)
                    ->orderBy('tanggal_pengajuan', 'desc')
                    ->get();

        return response()->json([
            'message' => 'Berhasil mengambil data izin/cuti',
            'data' => $izin
        ]);
    }

    /**
     * Get leave requests by status
     */
    public function getByStatus(Request $request)
    {
        $user = Auth::user();
        $userId = $user->getAuthIdentifier();

        $status = $request->query('status');

        $query = Cuti::where('user_id', $userId);

        if ($status) {
            $query->where('status', $status);
        }

        $izin = $query->orderBy('tanggal_pengajuan', 'desc')->get();

        return response()->json([
            'message' => 'Berhasil mengambil data izin/cuti',
            'data' => $izin
        ]);
    }

    /**
     * Get details of a specific leave request
     */
    public function getDetail($id)
    {
        $user = Auth::user();
        $userId = $user->getAuthIdentifier();

        $izin = Cuti::where('id', $id)
                    ->where('user_id', $userId)
                    ->first();

        if (!$izin) {
            return response()->json(['message' => 'Data izin/cuti tidak ditemukan'], 404);
        }

        // Add full URL for bukti_file if exists
        if (isset($izin->bukti_file) && $izin->bukti_file) {
            $izin->bukti_file_url = asset('storage/' . $izin->bukti_file);
        }

        return response()->json([
            'message' => 'Berhasil mengambil detail izin/cuti',
            'data' => $izin
        ]);
    }

    /**
     * Cancel a pending leave request
     */
    public function cancel($id)
    {
        $user = Auth::user();
        $userId = $user->getAuthIdentifier();

        try {
            $izin = Cuti::where('id', $id)
                        ->where('user_id', $userId)
                        ->where('status', 'pending')
                        ->first();

            if (!$izin) {
                return response()->json(['message' => 'Pengajuan izin/cuti tidak dapat dibatalkan'], 400);
            }

            // Delete the request
            $izin->delete();

            return response()->json([
                'message' => 'Pengajuan izin/cuti berhasil dibatalkan',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan saat membatalkan pengajuan',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get leave request status summary for the current user
     */
    public function getSummary()
    {
        $user = Auth::user();
        $userId = $user->getAuthIdentifier();

        // Count by status
        $pending = Cuti::where('user_id', $userId)
                      ->where('status', 'pending')
                      ->count();

        $approved = Cuti::where('user_id', $userId)
                       ->where('status', 'disetujui')
                       ->count();

        $rejected = Cuti::where('user_id', $userId)
                       ->where('status', 'ditolak')
                       ->count();

        // Count by month for current year
        $currentYear = Carbon::now()->year;
        $monthlyCount = [];

        for ($month = 1; $month <= 12; $month++) {
            $monthlyCount[$month] = Cuti::where('user_id', $userId)
                                       ->whereYear('tanggal_pengajuan', $currentYear)
                                       ->whereMonth('tanggal_pengajuan', $month)
                                       ->count();
        }

        return response()->json([
            'message' => 'Berhasil mengambil ringkasan izin/cuti',
            'data' => [
                'status_summary' => [
                    'pending' => $pending,
                    'disetujui' => $approved,
                    'ditolak' => $rejected,
                    'total' => $pending + $approved + $rejected
                ],
                'monthly_summary' => [
                    'year' => $currentYear,
                    'data' => $monthlyCount
                ]
            ]
        ]);
    }
}
