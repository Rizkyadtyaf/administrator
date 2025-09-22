@extends('layouts.app')

@section('page-title', 'Kelola Report')
@section('page-description', 'Laporan pendapatan dan analisis keuangan')

@section('content')
<div class="w-full mx-auto px-4 sm:px-6 lg:px-8 font-sans bg-blue-100/50 rounded-xl p-6 sm:p-8">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Laporan Pendapatan</h2>
            </div>
            <div class="flex items-center space-x-4">
                <!-- Filter Status -->
                <div class="relative">
                    <select id="statusFilter" onchange="filterByStatus()" class="appearance-none bg-white border border-gray-300 rounded-lg px-4 py-2 pr-8 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent cursor-pointer">
                        <option value="all">Filter Pendapatan</option>
                        <option value="all">Semua Data</option>
                        <option value="positive">Sukses</option>
                        <option value="negative">Pending</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                </div>
                
                <!-- Export Button -->
                <button onclick="showComingSoonAlert()" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Export Laporan
                </button>
            </div>
        </div>
        
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Total Pendapatan -->
            <div class="bg-gray-800 rounded-xl p-6 text-white">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="text-gray-300 text-sm font-medium">Total Pendapatan</p>
                        <p class="text-3xl font-bold">Rp 45.750.000</p>
                    </div>
                    <div class="flex items-center text-green-400">
                        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"/>
                        </svg>
                    </div>
                </div>
                <p class="text-green-400 text-sm font-medium">+8.5% dari bulan lalu</p>
            </div>
            
            <!-- Transaksi Sukses -->
            <div class="bg-gray-800 rounded-xl p-6 text-white">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="text-gray-300 text-sm font-medium">Transaksi Sukses</p>
                        <p class="text-3xl font-bold">305</p>
                    </div>
                    <div class="flex items-center justify-center w-3 h-3 bg-green-500 rounded-full">
                    </div>
                </div>
                <p class="text-gray-300 text-sm">Bulan ini</p>
            </div>
            
            <!-- Transaksi Pending -->
            <div class="bg-gray-800 rounded-xl p-6 text-white">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="text-gray-300 text-sm font-medium">Transaksi Pending</p>
                        <p class="text-3xl font-bold">12</p>
                    </div>
                    <div class="flex items-center justify-center w-3 h-3 bg-yellow-500 rounded-full">
                    </div>
                </div>
                <p class="text-gray-300 text-sm">Perlu ditindaklanjuti</p>
            </div>
        </div>
    </div>
    
    <!-- Data Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Periode
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Total Pendapatan
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Transaksi Sukses
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Transaksi Pending
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Pertumbuhan
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200" id="reportTableBody">
                    <tr class="hover:bg-gray-50" data-growth="positive">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            Januari 2024
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            Rp 45.750.000
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            305
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            12
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                +8.5%
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <button onclick="showComingSoonAlert()" class="text-blue-600 hover:text-blue-900 font-medium">Detail</button>
                        </td>
                    </tr>
                    <tr class="hover:bg-gray-50" data-growth="positive">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            Desember 2023
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            Rp 42.150.000
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            281
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            8
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                +12.3%
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <button onclick="showComingSoonAlert()" class="text-blue-600 hover:text-blue-900 font-medium">Detail</button>
                        </td>
                    </tr>
                    <tr class="hover:bg-gray-50" data-growth="positive">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            November 2023
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            Rp 37.850.000
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            248
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            15
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                +5.8%
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <button onclick="showComingSoonAlert()" class="text-blue-600 hover:text-blue-900 font-medium">Detail</button>
                        </td>
                    </tr>
                    <tr class="hover:bg-gray-50" data-growth="negative">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            Oktober 2023
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            Rp 35.750.000
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            225
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            18
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                -2.1%
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <button onclick="showComingSoonAlert()" class="text-blue-600 hover:text-blue-900 font-medium">Detail</button>
                        </td>
                    </tr>
                    <tr class="hover:bg-gray-50" data-growth="positive">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            September 2023
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            Rp 36.520.000
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            232
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            11
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                +7.9%
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <button onclick="showComingSoonAlert()" class="text-blue-600 hover:text-blue-900 font-medium">Detail</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function showComingSoonAlert() {
        Swal.fire({
            title: 'Coming Soon!',
            text: 'Fitur ini akan segera tersedia',
            icon: 'info',
            confirmButtonText: 'OK',
            confirmButtonColor: '#3B82F6'
        });
    }

    function filterByStatus() {
        const filterValue = document.getElementById('statusFilter').value;
        const tableBody = document.getElementById('reportTableBody');
        const rows = tableBody.getElementsByTagName('tr');

        for (let i = 0; i < rows.length; i++) {
            const row = rows[i];
            const growthType = row.getAttribute('data-growth');

            if (filterValue === 'all') {
                row.style.display = '';
            } else if (filterValue === 'positive' && growthType === 'positive') {
                row.style.display = '';
            } else if (filterValue === 'negative' && growthType === 'negative') {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        }

        // Show notification
        const selectedText = document.getElementById('statusFilter').options[document.getElementById('statusFilter').selectedIndex].text;
        if (filterValue !== 'all') {
            Swal.fire({
                title: 'Filter Diterapkan!',
                text: `Menampilkan data: ${selectedText}`,
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
        }
    }
</script>
@endsection
