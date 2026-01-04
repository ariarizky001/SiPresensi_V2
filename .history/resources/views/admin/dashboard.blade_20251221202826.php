@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
<style>
    .info-box {
        transition: all 0.3s ease;
        border-radius: 15px;
        overflow: hidden;
    }
    .info-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 15px rgba(0,0,0,0.1);
    }
    .info-box-icon {
        width: 70px;
        height: 70px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 2rem;
    }
    .bg-primary-gradient {
        background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
    }
    .bg-success-gradient {
        background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
    }
    .bg-warning-gradient {
        background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%);
    }
    .bg-danger-gradient {
        background: linear-gradient(135deg, #e74a3b 0%, #be2617 100%);
    }
    .chart-container {
        background: white;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        margin-top: 2rem;
    }
    .stat-title {
        font-size: 1.1rem;
        color: #6c757d;
        margin-bottom: 0.5rem;
    }
    .welcome-section {
        background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        color: white;
        border-radius: 15px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 4px 15px rgba(78, 115, 223, 0.2);
    }
    .badge {
        width: 20px;
        height: 20px;
        display: inline-block;
        border-radius: 50%;
    }
    .content {
        padding: 2rem;
    }
</style>
@endpush

@section('content')
<div class="container-fluid p-0">
    <!-- Welcome Section -->
    <div class="welcome-section">
        <h1 class="h3 mb-0">Selamat Datang, {{ Auth::user()->name }}!</h1>
        <p class="mb-0 mt-2 opacity-75">Berikut adalah ringkasan data kehadiran hari ini</p>
    </div>

    <!-- Stats Cards -->
    <div class="row">
        <!-- Total Pegawai -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="info-box bg-white">
                <div class="d-flex p-3 align-items-center">
                    <div class="info-box-icon bg-primary-gradient text-white mr-3">
                <i class="fas fa-users"></i>
            </div>
            <div>
                        <div class="stat-title">Total Pegawai</div>
                        <div class="h4 mb-0 font-weight-bold">{{ $totalPegawai ?? 5 }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pegawai Masuk -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="info-box bg-white">
                <div class="d-flex p-3 align-items-center">
                    <div class="info-box-icon bg-success-gradient text-white mr-3">
                        <i class="fas fa-user-check"></i>
            </div>
            <div>
                        <div class="stat-title">Pegawai Masuk</div>
                        <div class="h4 mb-0 font-weight-bold">{{ $pegawaiMasuk ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pegawai Terlambat -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="info-box bg-white">
                <div class="d-flex p-3 align-items-center">
                    <div class="info-box-icon bg-warning-gradient text-white mr-3">
                        <i class="fas fa-clock"></i>
            </div>
            <div>
                        <div class="stat-title">Terlambat</div>
                        <div class="h4 mb-0 font-weight-bold">{{ $pegawaiTerlambat ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pegawai Tidak Masuk -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="info-box bg-white">
                <div class="d-flex p-3 align-items-center">
                    <div class="info-box-icon bg-danger-gradient text-white mr-3">
                        <i class="fas fa-user-times"></i>
            </div>
            <div>
                        <div class="stat-title">Tidak Masuk</div>
                        <div class="h4 mb-0 font-weight-bold">{{ $pegawaiTidakMasuk ?? 0 }}</div>
                    </div>
                </div>
            </div>
            </div>
        </div>

    
    <div class="row">
        <div class="col-12">
            <div class="chart-container">
                <h5 class="text-center mb-4">Statistik Kehadiran Hari Ini</h5>
                <div class="d-flex justify-content-center">
                    <div style="max-width: 400px;">
                        <canvas id="attendanceChart"></canvas>
                    </div>
                </div>
                <div class="text-center mt-4">
                    <div class="d-inline-flex align-items-center mr-4">
                        <span class="badge badge-success mr-2">&nbsp;</span>
                        <span>Masuk</span>
                    </div>
                    <div class="d-inline-flex align-items-center">
                        <span class="badge badge-warning mr-2">&nbsp;</span>
                        <span>Belum Masuk</span>
                    </div>
            </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('attendanceChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Masuk', 'Belum Masuk'],
            datasets: [{
                data: [{{ $pegawaiMasuk ?? 0 }}, {{ ($totalPegawai ?? 5) - ($pegawaiMasuk ?? 0) }}],
                backgroundColor: [
                    '#28a745',
                    '#ffc107'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            cutout: '70%',
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
});
</script>
@endpush
