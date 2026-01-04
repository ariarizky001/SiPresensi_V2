<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pegawai;
use App\Services\WaapiService;
use App\Models\PesanWhatsapp;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ScheduleController extends Controller
{
    protected $waapi;

    public function showForm()
    {
        $pegawai = \App\Models\Pegawai::all(); // ambil semua data pegawai

        return view('admin.jadwal.index', compact('pegawai'));
    }

    public function __construct(WaapiService $waapi)
    {
        $this->waapi = $waapi;
    }

public function kirimPesan(Request $request, WaapiService $waapi)
{
    $request->validate([
        'template' => 'required',
        'pegawai_id' => 'required|array',
    ]);

    $template = $request->template;
    $pesan = '';

    if ($template === 'rapat') {
        $pesan = "Assalamu'alaikum,\n\nDengan hormat,\nKami mengundang Bapak/Ibu untuk menghadiri rapat dengan rincian:\n\n📅 Tanggal: {$request->tanggal}\n🕒 Jam: {$request->jam}\n📍 Lokasi: {$request->lokasi}\n📌 Topik: {$request->topik}\n\nTerima kasih.";
    } elseif ($template === 'monitoring') {
        $pesan = "Yth. Bapak/Ibu,\n\nKami akan melakukan kunjungan monitoring dengan rincian:\n\n📅 Tanggal: {$request->tanggal}\n📍 Lokasi Tujuan: {$request->lokasi}\n📌 Keperluan: {$request->keperluan}\n\nMohon kesiapan.";
    } elseif ($template === 'custom') {
        $pesan = $request->pesan_custom;
    }

    $berhasil = 0;
    $gagal = 0;

    foreach ($request->pegawai_id as $id) {
        $pegawai = Pegawai::find($id);
        if (!$pegawai) continue;

        // Simpan dulu
        $pesanWA = PesanWhatsapp::create([
            'pegawai_id' => $pegawai->id,
            'pesan' => $pesan,
            'status' => 'tertunda',
        ]);

        // Kirim via WaapiService
        $res = $waapi->sendMessage($pegawai->telepon, $pesan);

        if (isset($res['success']) && $res['success']) {
            $pesanWA->update(['status' => 'terkirim']);
            $berhasil++;
        } else {
            $pesanWA->update(['status' => 'gagal']);
            $gagal++;
        }
    }

    return redirect()->back()->with('success', "Pesan berhasil dikirim ke {$berhasil} pegawai, gagal: {$gagal}.");
}

public function kirimWA(Request $request)
{
    $request->validate([
        'pegawai_id' => 'required|exists:pegawais,id',
    ]);

    $pegawai = Pegawai::findOrFail($request->pegawai_id);
    $phone = $this->formatPhoneNumber($pegawai->telepon);
    $message = "Jadwal Anda hari ini sudah tersedia, silakan cek dashboard.";

    Log::info("Mencoba kirim WA ke: {$pegawai->nama} ({$phone})");

    try {
        // Gunakan WaapiService yang sudah diinjeksi
        $response = $this->waapi->sendMessage($phone, $message);

        Log::info("Respons kirim WA: " . json_encode($response));

        if (isset($response['success']) && $response['success']) {
            $provider = isset($response['provider']) ? $response['provider'] : 'waapi';
            $successMsg = "Pesan WhatsApp berhasil dikirim ke {$pegawai->nama} menggunakan $provider";
            return response()->json(['status' => 'success', 'message' => $successMsg]);
        } else {
            $errorMsg = isset($response['error']) ? $response['error'] : 'Tidak ada detail error';
            Log::error("Gagal kirim WA: " . $errorMsg);
            return response()->json(['status' => 'error', 'message' => 'Gagal mengirim pesan: ' . $errorMsg], 400);
        }

    } catch (\Exception $e) {
        Log::error("Exception kirim WA: " . $e->getMessage());
        return response()->json(['status' => 'error', 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
    }
}

    private function buatPesan(Request $request)
    {
        switch ($request->template) {
            case 'rapat':
                return "Assalamu'alaikum,\n\nDengan hormat,\nKami mengundang Bapak/Ibu untuk menghadiri rapat dengan rincian:\n\n📅 Tanggal: {$request->tanggal}\n🕒 Jam: {$request->jam}\n📍 Lokasi: {$request->lokasi}\n📌 Topik: {$request->topik}\n\nTerima kasih.";
            case 'monitoring':
                return "Yth. Bapak/Ibu,\n\nKami akan melakukan kunjungan monitoring dengan rincian:\n\n📅 Tanggal: {$request->tanggal}\n📍 Lokasi Tujuan: {$request->lokasi}\n📌 Keperluan: {$request->keperluan}\n\nMohon kesiapan.";
            case 'custom':
                return $request->pesan_custom;
            default:
                return '';
        }
    }

    protected function formatPhoneNumber($number)
    {
        // Remove any non-digit characters
        $number = preg_replace('/[^0-9]/', '', $number);

        // If number starts with '0', replace it with '62' (Indonesia country code)
        if (substr($number, 0, 1) === '0') {
            $number = '62' . substr($number, 1);
        }

        // If number doesn't start with country code, add it
        if (substr($number, 0, 2) !== '62') {
            $number = '62' . $number;
        }

        return $number;
    }
}


