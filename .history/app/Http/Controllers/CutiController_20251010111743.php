<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Cuti;
use App\Models\User;
use App\Services\AutoAbsensiService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CutiController extends Controller
{
    public function index(Request $request)
    {
        // Filter by status if provided
        $status = $request->query('status');
        $query = Cuti::with(['user' => function($query) {
            $query->select('id', 'name', 'email');
        }]);

        if ($status) {
            $query->where('status', $status);
        }

        // Get the data
        $cuti = $query->latest()->get();

        // Count by status for summary
        $countPending = Cuti::where('status', 'pending')->count();
        $countDisetujui = Cuti::where('status', 'disetujui')->count();
        $countDitolak = Cuti::where('status', 'ditolak')->count();

        return view('admin.cuti.index', compact('cuti', 'status', 'countPending', 'countDisetujui', 'countDitolak'));
    }

    public function acc($id)
    {
        try {
            DB::beginTransaction();

            $cuti = Cuti::find($id);

            // Check if cuti exists
            if (!$cuti) {
                DB::rollBack();
                return back()->with('error', 'Permohonan cuti tidak ditemukan.');
            }

            // Only update if status is pending
            if ($cuti->status === 'pending') {
                $cuti->status = 'disetujui';
                $cuti->save();

                // Generate automatic attendance records
                $autoAbsensiService = new AutoAbsensiService();
                $absensiGenerated = $autoAbsensiService->generateAbsensiForCuti($cuti);

                if (!$absensiGenerated) {
                    // Log warning but don't fail the approval
                    \Log::warning("Failed to generate auto absensi for cuti {$cuti->id}, but cuti was approved");
                }

                // TODO: Add notification to user here if needed
                // You can implement notification to mobile app here using FCM or other methods

                DB::commit();
                return back()->with('success', 'Permohonan cuti berhasil disetujui dan absensi otomatis telah dibuat.');
            }

            DB::rollBack();
            return back()->with('error', 'Permohonan cuti tidak dapat disetujui karena status sudah berubah.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function tolak(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $cuti = Cuti::find($id);

            // Check if cuti exists
            if (!$cuti) {
                DB::rollBack();
                return back()->with('error', 'Permohonan cuti tidak ditemukan.');
            }

            // Only update if status is pending
            if ($cuti->status === 'pending') {
                $cuti->status = 'ditolak';
                $cuti->alasan_penolakan = $request->input('alasan_penolakan', 'Tidak ada alasan yang diberikan');
                $cuti->save();

                // Remove automatic attendance records if they exist
                $autoAbsensiService = new AutoAbsensiService();
                $autoAbsensiService->removeAbsensiForCuti($cuti);

                // TODO: Add notification to user here if needed
                // You can implement notification to mobile app here using FCM or other methods

                DB::commit();
                return back()->with('success', 'Permohonan cuti berhasil ditolak.');
            }

            DB::rollBack();
            return back()->with('error', 'Permohonan cuti tidak dapat ditolak karena status sudah berubah.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function detail($id)
    {
        $cuti = Cuti::with('user')->findOrFail($id);
        return view('admin.cuti.detail', compact('cuti'));
    }

    /**
     * Create a new leave request from admin panel (optional)
     */
    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            $request->validate([
                'user_id' => 'required|exists:users,id',
                'jenis_pengajuan' => 'required|string',
                'tanggal_pengajuan' => 'required|date',
                'tanggal_mulai' => 'required|date',
                'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
                'keterangan' => 'nullable|string',
            ]);

            // Calculate number of days
            $startDate = Carbon::parse($request->input('tanggal_mulai'));
            $endDate = Carbon::parse($request->input('tanggal_selesai'));
            $jumlah_hari = $endDate->diffInDays($startDate) + 1;

            // Create new leave request
            $cuti = new Cuti([
                'user_id' => $request->input('user_id'),
                'jenis_pengajuan' => $request->input('jenis_pengajuan'),
                'tanggal_pengajuan' => $request->input('tanggal_pengajuan'),
                'tanggal_mulai' => $request->input('tanggal_mulai'),
                'tanggal_selesai' => $request->input('tanggal_selesai'),
                'jumlah_hari' => $jumlah_hari,
                'keterangan' => $request->input('keterangan'),
                'status' => 'pending',
            ]);

            $cuti->save();

            DB::commit();
            return redirect()->route('cuti.index')->with('success', 'Permohonan cuti berhasil dibuat.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }
}
