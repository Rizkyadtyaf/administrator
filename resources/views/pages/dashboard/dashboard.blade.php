@extends('layouts.app', ['title' => 'Dashboard - Web Administrator'])

@section('page-title', 'Dashboard Administrator')
@section('page-description', 'Kelola sistem ISP Anda dengan mudah dan efisien')

@section('content')

<div class="w-full px-4 sm:px-6 lg:px-8 font-sans">
    <!-- Stats Cards -->
    @include('pages.dashboard.components.card-statistic')
    
    <!-- Main Content Area - Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 lg:gap-6 mb-6 lg:mb-8">
        <!-- Chart 1: Tren Pengguna -->
        <div class="bg-white rounded-lg shadow p-4 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-4 sm:mb-6">
                <h3 class="text-base sm:text-lg font-semibold text-gray-900 mb-2 sm:mb-0">Tren Pengguna Bulanan</h3>
                <div class="flex items-center space-x-2">
                    <div class="w-3 h-3 bg-blue-500 rounded-full"></div>
                    <span class="text-xs sm:text-sm text-gray-600">Total Pengguna</span>
                </div>
            </div>
            <div class="h-48 sm:h-64">
                <canvas id="userChart"></canvas>
            </div>
        </div>

        <!-- Chart 2: Status PPPoE -->
        <div class="bg-white rounded-lg shadow p-4 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-4 sm:mb-6">
                <h3 class="text-base sm:text-lg font-semibold text-gray-900 mb-2 sm:mb-0">Status PPPoE</h3>
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-2">
                        <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                        <span class="text-xs sm:text-sm text-gray-600">Aktif</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                        <span class="text-xs sm:text-sm text-gray-600">Tidak Aktif</span>
                    </div>
                </div>
            </div>
            <div class="h-48 sm:h-64">
                <canvas id="pppoeChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Chart 3: Pembayaran Pending -->
    <div class="bg-white rounded-lg shadow p-4 sm:p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-4 sm:mb-6">
            <h3 class="text-base sm:text-lg font-semibold text-gray-900 mb-2 sm:mb-0">Tren Pembayaran Pending</h3>
            <div class="flex items-center space-x-2">
                <div class="w-3 h-3 bg-yellow-500 rounded-full"></div>
                <span class="text-xs sm:text-sm text-gray-600">Pembayaran Pending</span>
            </div>
        </div>
        <div class="h-48 sm:h-64">
            <canvas id="paymentChart"></canvas>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Chart 1: Tren Pengguna
    const userCtx = document.getElementById('userChart').getContext('2d');
    new Chart(userCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Total Pengguna',
                data: [2200, 2300, 2400, 2500, 2600, 2700, 2750, 2800, 2820, 2840, 2845, 2847],
                borderColor: '#3B82F6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: false,
                    min: 2000,
                    grid: {
                        color: 'rgba(0,0,0,0.1)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // Chart 2: Status PPPoE (Doughnut Chart)
    const pppoeCtx = document.getElementById('pppoeChart').getContext('2d');
    new Chart(pppoeCtx, {
        type: 'doughnut',
        data: {
            labels: ['PPPoE Aktif', 'PPPoE Tidak Aktif'],
            datasets: [{
                data: [2234, 613],
                backgroundColor: ['#10B981', '#EF4444'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });

    // Chart 3: Pembayaran Pending
    const paymentCtx = document.getElementById('paymentChart').getContext('2d');
    new Chart(paymentCtx, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Pembayaran Pending',
                data: [80, 85, 90, 95, 100, 110, 120, 130, 140, 145, 150, 156],
                backgroundColor: '#1F2937',
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0,0,0,0.1)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
});
</script>
@endsection
