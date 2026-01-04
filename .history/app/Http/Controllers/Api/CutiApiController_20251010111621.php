<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cuti;
use App\Models\User;
use App\Services\AutoAbsensiService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class CutiApiController extends Controller
{
    /**
     * Get list of leave requests for authenticated user
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        try {
            // Get authenticated user
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                    'data' => null
                ], 401);
            }

            // Build query
            $query = Cuti::with(['user' => function($query) {
                $query->select('id', 'name', 'email');
            }])->where('user_id', $user->id);

            // Filter by status if provided
            if ($request->has('status') && $request->status !== '') {
                $query->where('status', $request->status);
            }

            // Filter by date range if provided
            if ($request->has('start_date') && $request->start_date !== '') {
                $query->where('tanggal_pengajuan', '>=', $request->start_date);
            }

            if ($request->has('end_date') && $request->end_date !== '') {
                $query->where('tanggal_pengajuan', '<=', $request->end_date);
            }

            // Pagination
            $perPage = $request->get('per_page', 10);
            $cuti = $query->orderBy('created_at', 'desc')->paginate($perPage);

            // Format response data
            $formattedData = $cuti->getCollection()->map(function ($item) {
                return [
                    'id' => $item->id,
                    'jenis_pengajuan' => $item->jenis_pengajuan,
                    'tanggal_pengajuan' => $item->tanggal_pengajuan->format('Y-m-d'),
                    'tanggal_mulai' => $item->tanggal_mulai->format('Y-m-d'),
                    'tanggal_selesai' => $item->tanggal_selesai->format('Y-m-d'),
                    'jumlah_hari' => $item->jumlah_hari,
                    'keterangan' => $item->keterangan,
                    'status' => $item->status,
                    'status_label' => $this->getStatusLabel($item->status),
                    'alasan_penolakan' => $item->alasan_penolakan,
                    'bukti_file' => $item->bukti_file ? asset('storage/' . $item->bukti_file) : null,
                    'created_at' => $item->created_at->format('Y-m-d H:i:s'),
                    'updated_at' => $item->updated_at->format('Y-m-d H:i:s'),
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Data cuti berhasil diambil',
                'data' => [
                    'cuti' => $formattedData,
                    'pagination' => [
                        'current_page' => $cuti->currentPage(),
                        'last_page' => $cuti->lastPage(),
                        'per_page' => $cuti->perPage(),
                        'total' => $cuti->total(),
                        'from' => $cuti->firstItem(),
                        'to' => $cuti->lastItem(),
                    ]
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }

    /**
     * Get detail of specific leave request
     *
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Request $request, $id)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                    'data' => null
                ], 401);
            }

            $cuti = Cuti::with(['user' => function($query) {
                $query->select('id', 'name', 'email');
            }])->where('id', $id)
               ->where('user_id', $user->id)
               ->first();

            if (!$cuti) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data cuti tidak ditemukan',
                    'data' => null
                ], 404);
            }

            $formattedData = [
                'id' => $cuti->id,
                'jenis_pengajuan' => $cuti->jenis_pengajuan,
                'tanggal_pengajuan' => $cuti->tanggal_pengajuan->format('Y-m-d'),
                'tanggal_mulai' => $cuti->tanggal_mulai->format('Y-m-d'),
                'tanggal_selesai' => $cuti->tanggal_selesai->format('Y-m-d'),
                'jumlah_hari' => $cuti->jumlah_hari,
                'keterangan' => $cuti->keterangan,
                'status' => $cuti->status,
                'status_label' => $this->getStatusLabel($cuti->status),
                'alasan_penolakan' => $cuti->alasan_penolakan,
                'bukti_file' => $cuti->bukti_file ? asset('storage/' . $cuti->bukti_file) : null,
                'created_at' => $cuti->created_at->format('Y-m-d H:i:s'),
                'updated_at' => $cuti->updated_at->format('Y-m-d H:i:s'),
                'user' => [
                    'id' => $cuti->user->id,
                    'name' => $cuti->user->name,
                    'email' => $cuti->user->email,
                ]
            ];

            return response()->json([
                'success' => true,
                'message' => 'Detail cuti berhasil diambil',
                'data' => $formattedData
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }

    /**
     * Create new leave request
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                    'data' => null
                ], 401);
            }

            // Validation rules
            $validator = Validator::make($request->all(), [
                'jenis_pengajuan' => 'required|string|in:Izin,Sakit,Cuti Tahunan,Cuti Melahirkan,Cuti Khusus',
                'tanggal_mulai' => 'required|date|after_or_equal:today',
                'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
                'keterangan' => 'required|string|max:500',
                'bukti_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048', // 2MB max
            ], [
                'jenis_pengajuan.required' => 'Jenis pengajuan wajib diisi',
                'jenis_pengajuan.in' => 'Jenis pengajuan harus salah satu dari: Izin, Sakit, Cuti Tahunan, Cuti Melahirkan, Cuti Khusus',
                'tanggal_mulai.required' => 'Tanggal mulai wajib diisi',
                'tanggal_mulai.after_or_equal' => 'Tanggal mulai tidak boleh sebelum hari ini',
                'tanggal_selesai.required' => 'Tanggal selesai wajib diisi',
                'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai',
                'keterangan.required' => 'Keterangan wajib diisi',
                'keterangan.max' => 'Keterangan maksimal 500 karakter',
                'bukti_file.file' => 'File bukti harus berupa file',
                'bukti_file.mimes' => 'File bukti harus berupa PDF, JPG, JPEG, atau PNG',
                'bukti_file.max' => 'File bukti maksimal 2MB',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'data' => [
                        'errors' => $validator->errors()
                    ]
                ], 422);
            }

            DB::beginTransaction();

            // Calculate number of days
            $startDate = Carbon::parse($request->tanggal_mulai);
            $endDate = Carbon::parse($request->tanggal_selesai);
            $jumlah_hari = $endDate->diffInDays($startDate) + 1;

            // Handle file upload
            $bukti_file = null;
            if ($request->hasFile('bukti_file')) {
                $file = $request->file('bukti_file');
                $filename = 'cuti_' . time() . '_' . $user->id . '.' . $file->getClientOriginalExtension();
                $bukti_file = $file->storeAs('cuti', $filename, 'public');
            }

            // Create new leave request
            $cuti = new Cuti([
                'user_id' => $user->id,
                'jenis_pengajuan' => $request->jenis_pengajuan,
                'tanggal_pengajuan' => Carbon::now()->format('Y-m-d'),
                'tanggal_mulai' => $request->tanggal_mulai,
                'tanggal_selesai' => $request->tanggal_selesai,
                'jumlah_hari' => $jumlah_hari,
                'keterangan' => $request->keterangan,
                'bukti_file' => $bukti_file,
                'status' => 'pending',
            ]);

            $cuti->save();

            DB::commit();

            // Format response
            $formattedData = [
                'id' => $cuti->id,
                'jenis_pengajuan' => $cuti->jenis_pengajuan,
                'tanggal_pengajuan' => $cuti->tanggal_pengajuan->format('Y-m-d'),
                'tanggal_mulai' => $cuti->tanggal_mulai->format('Y-m-d'),
                'tanggal_selesai' => $cuti->tanggal_selesai->format('Y-m-d'),
                'jumlah_hari' => $cuti->jumlah_hari,
                'keterangan' => $cuti->keterangan,
                'status' => $cuti->status,
                'status_label' => $this->getStatusLabel($cuti->status),
                'bukti_file' => $cuti->bukti_file ? asset('storage/' . $cuti->bukti_file) : null,
                'created_at' => $cuti->created_at->format('Y-m-d H:i:s'),
            ];

            return response()->json([
                'success' => true,
                'message' => 'Permohonan cuti berhasil dibuat',
                'data' => $formattedData
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }

    /**
     * Update leave request (only if status is pending)
     *
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                    'data' => null
                ], 401);
            }

            $cuti = Cuti::where('id', $id)
                       ->where('user_id', $user->id)
                       ->first();

            if (!$cuti) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data cuti tidak ditemukan',
                    'data' => null
                ], 404);
            }

            if ($cuti->status !== 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'Permohonan cuti tidak dapat diubah karena status sudah ' . $this->getStatusLabel($cuti->status),
                    'data' => null
                ], 400);
            }

            // Validation rules
            $validator = Validator::make($request->all(), [
                'jenis_pengajuan' => 'sometimes|required|string|in:Izin,Sakit,Cuti Tahunan,Cuti Melahirkan,Cuti Khusus',
                'tanggal_mulai' => 'sometimes|required|date|after_or_equal:today',
                'tanggal_selesai' => 'sometimes|required|date|after_or_equal:tanggal_mulai',
                'keterangan' => 'sometimes|required|string|max:500',
                'bukti_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'data' => [
                        'errors' => $validator->errors()
                    ]
                ], 422);
            }

            DB::beginTransaction();

            // Update fields if provided
            if ($request->has('jenis_pengajuan')) {
                $cuti->jenis_pengajuan = $request->jenis_pengajuan;
            }

            if ($request->has('tanggal_mulai')) {
                $cuti->tanggal_mulai = $request->tanggal_mulai;
            }

            if ($request->has('tanggal_selesai')) {
                $cuti->tanggal_selesai = $request->tanggal_selesai;
            }

            if ($request->has('keterangan')) {
                $cuti->keterangan = $request->keterangan;
            }

            // Recalculate days if dates changed
            if ($request->has('tanggal_mulai') || $request->has('tanggal_selesai')) {
                $startDate = Carbon::parse($cuti->tanggal_mulai);
                $endDate = Carbon::parse($cuti->tanggal_selesai);
                $cuti->jumlah_hari = $endDate->diffInDays($startDate) + 1;
            }

            // Handle file upload
            if ($request->hasFile('bukti_file')) {
                // Delete old file if exists
                if ($cuti->bukti_file) {
                    Storage::disk('public')->delete($cuti->bukti_file);
                }

                $file = $request->file('bukti_file');
                $filename = 'cuti_' . time() . '_' . $user->id . '.' . $file->getClientOriginalExtension();
                $cuti->bukti_file = $file->storeAs('cuti', $filename, 'public');
            }

            $cuti->save();

            DB::commit();

            // Format response
            $formattedData = [
                'id' => $cuti->id,
                'jenis_pengajuan' => $cuti->jenis_pengajuan,
                'tanggal_pengajuan' => $cuti->tanggal_pengajuan->format('Y-m-d'),
                'tanggal_mulai' => $cuti->tanggal_mulai->format('Y-m-d'),
                'tanggal_selesai' => $cuti->tanggal_selesai->format('Y-m-d'),
                'jumlah_hari' => $cuti->jumlah_hari,
                'keterangan' => $cuti->keterangan,
                'status' => $cuti->status,
                'status_label' => $this->getStatusLabel($cuti->status),
                'bukti_file' => $cuti->bukti_file ? asset('storage/' . $cuti->bukti_file) : null,
                'updated_at' => $cuti->updated_at->format('Y-m-d H:i:s'),
            ];

            return response()->json([
                'success' => true,
                'message' => 'Permohonan cuti berhasil diperbarui',
                'data' => $formattedData
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }

    /**
     * Delete leave request (only if status is pending)
     *
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Request $request, $id)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                    'data' => null
                ], 401);
            }

            $cuti = Cuti::where('id', $id)
                       ->where('user_id', $user->id)
                       ->first();

            if (!$cuti) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data cuti tidak ditemukan',
                    'data' => null
                ], 404);
            }

            if ($cuti->status !== 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'Permohonan cuti tidak dapat dihapus karena status sudah ' . $this->getStatusLabel($cuti->status),
                    'data' => null
                ], 400);
            }

            DB::beginTransaction();

            // Delete file if exists
            if ($cuti->bukti_file) {
                Storage::disk('public')->delete($cuti->bukti_file);
            }

            $cuti->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Permohonan cuti berhasil dihapus',
                'data' => null
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }

    /**
     * Get leave request history for authenticated user
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function history(Request $request)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                    'data' => null
                ], 401);
            }

            // Build query for user's leave history
            $query = Cuti::with(['user' => function($query) {
                $query->select('id', 'name', 'email');
            }])->where('user_id', $user->id);

            // Filter by status if provided
            if ($request->has('status') && $request->status !== '') {
                $query->where('status', $request->status);
            }

            // Filter by year if provided
            if ($request->has('year') && $request->year !== '') {
                $query->whereYear('tanggal_pengajuan', $request->year);
            }

            // Filter by month if provided
            if ($request->has('month') && $request->month !== '') {
                $query->whereMonth('tanggal_pengajuan', $request->month);
            }

            // Filter by date range if provided
            if ($request->has('start_date') && $request->start_date !== '') {
                $query->where('tanggal_pengajuan', '>=', $request->start_date);
            }

            if ($request->has('end_date') && $request->end_date !== '') {
                $query->where('tanggal_pengajuan', '<=', $request->end_date);
            }

            // Pagination
            $perPage = $request->get('per_page', 15);
            $cuti = $query->orderBy('created_at', 'desc')->paginate($perPage);

            // Format response data
            $formattedData = $cuti->getCollection()->map(function ($item) {
                return [
                    'id' => $item->id,
                    'jenis_pengajuan' => $item->jenis_pengajuan,
                    'tanggal_pengajuan' => $item->tanggal_pengajuan->format('Y-m-d'),
                    'tanggal_mulai' => $item->tanggal_mulai->format('Y-m-d'),
                    'tanggal_selesai' => $item->tanggal_selesai->format('Y-m-d'),
                    'jumlah_hari' => $item->jumlah_hari,
                    'keterangan' => $item->keterangan,
                    'status' => $item->status,
                    'status_label' => $this->getStatusLabel($item->status),
                    'alasan_penolakan' => $item->alasan_penolakan,
                    'bukti_file' => $item->bukti_file ? asset('storage/' . $item->bukti_file) : null,
                    'created_at' => $item->created_at->format('Y-m-d H:i:s'),
                    'updated_at' => $item->updated_at->format('Y-m-d H:i:s'),
                ];
            });

            // Get summary statistics
            $summary = [
                'total_requests' => Cuti::where('user_id', $user->id)->count(),
                'pending_requests' => Cuti::where('user_id', $user->id)->where('status', 'pending')->count(),
                'approved_requests' => Cuti::where('user_id', $user->id)->where('status', 'disetujui')->count(),
                'rejected_requests' => Cuti::where('user_id', $user->id)->where('status', 'ditolak')->count(),
                'total_days_approved' => Cuti::where('user_id', $user->id)->where('status', 'disetujui')->sum('jumlah_hari'),
            ];

            return response()->json([
                'success' => true,
                'message' => 'Riwayat cuti berhasil diambil',
                'data' => [
                    'history' => $formattedData,
                    'summary' => $summary,
                    'pagination' => [
                        'current_page' => $cuti->currentPage(),
                        'last_page' => $cuti->lastPage(),
                        'per_page' => $cuti->perPage(),
                        'total' => $cuti->total(),
                        'from' => $cuti->firstItem(),
                        'to' => $cuti->lastItem(),
                    ]
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }

    /**
     * Get leave request statistics for user
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function statistics(Request $request)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                    'data' => null
                ], 401);
            }

            $stats = [
                'total' => Cuti::where('user_id', $user->id)->count(),
                'pending' => Cuti::where('user_id', $user->id)->where('status', 'pending')->count(),
                'disetujui' => Cuti::where('user_id', $user->id)->where('status', 'disetujui')->count(),
                'ditolak' => Cuti::where('user_id', $user->id)->where('status', 'ditolak')->count(),
                'total_hari_cuti' => Cuti::where('user_id', $user->id)->where('status', 'disetujui')->sum('jumlah_hari'),
            ];

            return response()->json([
                'success' => true,
                'message' => 'Statistik cuti berhasil diambil',
                'data' => $stats
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }

    /**
     * Approve leave request (Admin only)
     * 
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function approve(Request $request, $id)
    {
        try {
            $user = $request->user();
            
            if (!$user || $user->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized - Admin access required',
                    'data' => null
                ], 403);
            }

            $cuti = Cuti::findOrFail($id);

            if ($cuti->status !== 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'Permohonan cuti tidak dapat disetujui karena status sudah berubah',
                    'data' => null
                ], 400);
            }

            DB::beginTransaction();

            $cuti->status = 'disetujui';
            $cuti->save();

            // Generate automatic attendance records
            $autoAbsensiService = new AutoAbsensiService();
            $absensiGenerated = $autoAbsensiService->generateAbsensiForCuti($cuti);

            if (!$absensiGenerated) {
                \Log::warning("Failed to generate auto absensi for cuti {$cuti->id}, but cuti was approved");
            }

            DB::commit();

            // Format response
            $formattedData = [
                'id' => $cuti->id,
                'status' => $cuti->status,
                'status_label' => $this->getStatusLabel($cuti->status),
                'updated_at' => $cuti->updated_at->format('Y-m-d H:i:s'),
                'absensi_generated' => $absensiGenerated,
            ];

            return response()->json([
                'success' => true,
                'message' => 'Permohonan cuti berhasil disetujui dan absensi otomatis telah dibuat',
                'data' => $formattedData
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }

    /**
     * Reject leave request (Admin only)
     * 
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function reject(Request $request, $id)
    {
        try {
            $user = $request->user();
            
            if (!$user || $user->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized - Admin access required',
                    'data' => null
                ], 403);
            }

            $validator = Validator::make($request->all(), [
                'alasan_penolakan' => 'required|string|max:500',
            ], [
                'alasan_penolakan.required' => 'Alasan penolakan wajib diisi',
                'alasan_penolakan.max' => 'Alasan penolakan maksimal 500 karakter',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'data' => [
                        'errors' => $validator->errors()
                    ]
                ], 422);
            }

            $cuti = Cuti::findOrFail($id);

            if ($cuti->status !== 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'Permohonan cuti tidak dapat ditolak karena status sudah berubah',
                    'data' => null
                ], 400);
            }

            DB::beginTransaction();

            $cuti->status = 'ditolak';
            $cuti->alasan_penolakan = $request->alasan_penolakan;
            $cuti->save();

            // Remove automatic attendance records if they exist
            $autoAbsensiService = new AutoAbsensiService();
            $autoAbsensiService->removeAbsensiForCuti($cuti);

            DB::commit();

            // Format response
            $formattedData = [
                'id' => $cuti->id,
                'status' => $cuti->status,
                'status_label' => $this->getStatusLabel($cuti->status),
                'alasan_penolakan' => $cuti->alasan_penolakan,
                'updated_at' => $cuti->updated_at->format('Y-m-d H:i:s'),
            ];

            return response()->json([
                'success' => true,
                'message' => 'Permohonan cuti berhasil ditolak',
                'data' => $formattedData
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }

    /**
     * Get attendance records for specific leave request
     * 
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAbsensi(Request $request, $id)
    {
        try {
            $user = $request->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                    'data' => null
                ], 401);
            }

            $cuti = Cuti::where('id', $id)
                       ->where('user_id', $user->id)
                       ->first();

            if (!$cuti) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data cuti tidak ditemukan',
                    'data' => null
                ], 404);
            }

            $autoAbsensiService = new AutoAbsensiService();
            $absensiRecords = $autoAbsensiService->getAbsensiForCuti($cuti);

            $formattedData = $absensiRecords->map(function ($item) {
                return [
                    'id' => $item->id,
                    'tanggal' => $item->tanggal->format('Y-m-d'),
                    'status' => $item->status,
                    'keterangan' => $item->keterangan,
                    'created_at' => $item->created_at->format('Y-m-d H:i:s'),
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Data absensi untuk cuti berhasil diambil',
                'data' => [
                    'cuti_id' => $cuti->id,
                    'cuti_status' => $cuti->status,
                    'absensi_records' => $formattedData,
                    'total_records' => $absensiRecords->count(),
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }

    /**
     * Get status label in Indonesian
     * 
     * @param string $status
     * @return string
     */
    private function getStatusLabel($status)
    {
        $labels = [
            'pending' => 'Menunggu Persetujuan',
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak'
        ];

        return $labels[$status] ?? $status;
    }
}
