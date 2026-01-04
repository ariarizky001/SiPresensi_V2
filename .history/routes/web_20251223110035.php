<?php


use App\Http\Controllers\CutiController;
use App\Http\Controllers\JamKerjaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SesiController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\AbsensiController;
use App\Http\Controllers\Admin\RekapAbsensiController;
use App\Http\Controllers\Admin\PegawaiController as AdminPegawaiController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\UnitKerjaController;

// Middleware web (default Laravel)
Route::middleware('web')->group(function () {

    // Halaman login (hanya untuk guest)
    Route::middleware('guest')->group(function () {
        Route::get('/', [SesiController::class, 'index'])->name('login');
        Route::post('/', [SesiController::class, 'login']);
    });

    // Logout (boleh diakses setelah login)
    Route::post('/logout', [SesiController::class, 'logout'])->name('logout');

    // Dashboard admin (hanya untuk role admin)
    Route::middleware(['auth', 'isAdmin'])->prefix('admin')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('admin');
        Route::get('/dashboard-stats', [AdminController::class, 'getDashboardStats'])->name('admin.dashboard.stats');



        // Lokasi Kantor
        Route::get('/lokasi', [LokasiController::class, 'index'])->name('lokasi.index');
        Route::get('/lokasi/create', [LokasiController::class, 'create'])->name('lokasi.create');
        Route::post('/lokasi', [LokasiController::class, 'store'])->name('lokasi.store');
        Route::get('/lokasi/{id}/edit', [LokasiController::class, 'edit'])->name('lokasi.edit');
        Route::put('/lokasi/{id}', [LokasiController::class, 'update'])->name('lokasi.update');
        Route::delete('/lokasi/{id}', [LokasiController::class, 'destroy'])->name('lokasi.destroy');

        // jam kerja
        Route::get('/jamkerja', [JamKerjaController::class, 'index'])->name('jamkerja.index');           // tampilkan list jam kerja
        Route::get('/jamkerja/create', [JamKerjaController::class, 'create'])->name('jamkerja.create');    // form tambah jam kerja
        Route::post('/jamkerja', [JamKerjaController::class, 'store'])->name('jamkerja.store');            // simpan data baru
        Route::get('/jamkerja/{id}/edit', [JamKerjaController::class, 'edit'])->name('jamkerja.edit');     // form edit jam kerja
        Route::put('/jamkerja/{id}', [JamKerjaController::class, 'update'])->name('jamkerja.update');      // update data
        Route::delete('/jamkerja/{id}', [JamKerjaController::class, 'destroy'])->name('jamkerja.destroy');  // hapus data

        // // Pegawai
        // Route::view('/staff', 'admin.staff')->name('pegawai.index');

        Route::get('/pegawai', [PegawaiController::class, 'index'])->name('pegawai.index');
        Route::get('/pegawai/create', [PegawaiController::class, 'create'])->name('pegawai.create');
        Route::post('/pegawai', [PegawaiController::class, 'store'])->name('pegawai.store');
        Route::get('/pegawai/{id}/edit', [PegawaiController::class, 'edit'])->name('pegawai.edit');
        Route::put('/pegawai/{id}', [PegawaiController::class, 'update'])->name('pegawai.update');
        Route::delete('/pegawai/{id}', [PegawaiController::class, 'destroy'])->name('pegawai.destroy');
        Route::post('/pegawai/{id}/reset-password', [PegawaiController::class, 'resetPassword'])->name('pegawai.reset-password');

        // Unit Kerja
        Route::get('/unitkerja', [UnitKerjaController::class, 'index'])->name('unitkerja.index');
        Route::get('/unitkerja/create', [UnitKerjaController::class, 'create'])->name('unitkerja.create');
        Route::post('/unitkerja', [UnitKerjaController::class, 'store'])->name('unitkerja.store');
        Route::get('/unitkerja/{id}', [UnitKerjaController::class, 'show'])->name('unitkerja.show');
        Route::get('/unitkerja/{id}/edit', [UnitKerjaController::class, 'edit'])->name('unitkerja.edit');
        Route::put('/unitkerja/{id}', [UnitKerjaController::class, 'update'])->name('unitkerja.update');
        Route::delete('/unitkerja/{id}', [UnitKerjaController::class, 'destroy'])->name('unitkerja.destroy');

        // penjadwalan
        // Route::view('/schedule', 'admin.schedule')->name('admin.schedule');
        Route::get('/schedule', [ScheduleController::class, 'showForm'])->name('jadwal.index');
        // Route::post('/admin/schedule/send-wa', [ScheduleController::class, 'sendWA'])->name('jadwal.kirim');
        Route::post('/jadwal/kirim', [ScheduleController::class, 'kirimPesan'])->name('jadwal.kirim');
        Route::post('/jadwal/kirim-wa', [ScheduleController::class, 'kirimWA'])->name('jadwal.kirim-wa');



        // cuti
        // Route::view('/cuti', 'admin.cuti')->name('admin.cuti');

        Route::get('/cuti', [CutiController::class, 'index'])->name('cuti.index');
        Route::get('/cuti/{id}/detail', [CutiController::class, 'detail'])->name('cuti.detail');
        Route::post('/cuti/{id}/acc', [CutiController::class, 'acc'])->name('cuti.acc');
        Route::post('/cuti/{id}/tolak', [CutiController::class, 'tolak'])->name('cuti.tolak');

        // gaji
        Route::view('/penggajian', 'admin.penggajian')->name('admin.penggajian');

        // absensi
        Route::get('/absensi', [AbsensiController::class, 'index'])->name('admin.absensi');
        Route::get('/absensi/{id}', [AbsensiController::class, 'show'])->name('admin.absensi.detail');
        Route::patch('/absensi/{id}/update-status', [AbsensiController::class, 'updateStatus'])->name('admin.absensi.updateStatus');
        Route::delete('/absensi/{id}', [AbsensiController::class, 'destroy'])->name('admin.absensi.destroy');

        // rekap absensi
        Route::get('/rekap-absensi', [RekapAbsensiController::class, 'index'])->name('admin.rekap-absensi.index');
        Route::post('/rekap-absensi/generate-per-pegawai', [RekapAbsensiController::class, 'generateRekapPerPegawai'])->name('admin.rekap-absensi.generate-per-pegawai');
        Route::post('/rekap-absensi/generate-per-opd', [RekapAbsensiController::class, 'generateRekapPerOPD'])->name('admin.rekap-absensi.generate-per-opd');
        Route::get('/rekap-absensi/get-data', [RekapAbsensiController::class, 'getAbsensiData'])->name('admin.rekap-absensi.get-data');
        Route::get('/rekap-absensi/get-data-opd', [RekapAbsensiController::class, 'getAbsensiDataOPD'])->name('admin.rekap-absensi.get-data-opd');
        Route::get('/rekap-absensi/get-pegawai-by-unit', [RekapAbsensiController::class, 'getPegawaiByUnit'])->name('admin.rekap-absensi.get-pegawai-by-unit');
        Route::get('/rekap-absensi/preview', [RekapAbsensiController::class, 'preview'])->name('admin.rekap-absensi.preview');

        // Akses Akun Pegawai Management
        Route::get('/akses-akun-pegawai', [AdminPegawaiController::class, 'index'])->name('admin.akses-akun-pegawai.index');
        Route::get('/akses-akun-pegawai/{id}/detail', [AdminPegawaiController::class, 'showAccessDetail'])->name('admin.akses-akun-pegawai.detail');
        Route::post('/akses-akun-pegawai/{id}/reset-device', [AdminPegawaiController::class, 'resetDevice'])->name('admin.akses-akun-pegawai.reset-device');

        // Menu khusus
        Route::view('/users', 'admin.users')->name('admin.users');
        Route::view('/roles', 'admin.roles')->name('admin.roles');


    });

    // Dashboard user (hanya untuk role user)
    Route::middleware(['auth', 'isUser'])->group(function () {
        Route::get('/user', function () {
            return view('user.dashboard');
        })->name('user');
    });

});

// Seeder route (temporary, remove after use)
