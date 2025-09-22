@extends('layouts.app', ['title' => 'Kelola Pengguna - Web Administrator'])

@section('page-title', 'Kelola Pengguna')
@section('page-description', 'Manajemen data pengguna sistem')

@section('content')
<div class="w-full px-4 sm:px-6 font-sans">
    <div class="bg-gray-50/80 backdrop-blur-sm rounded-xl p-6 sm:p-8 font-sans">
        <!-- Data Pengguna Section -->
        <div class="mb-8">
            <!-- Header Section -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8">
                <div class="mb-4 sm:mb-0">
                    <h2 class="text-2xl font-bold text-gray-900">Data Pengguna</h2>
                    <p class="text-sm text-gray-600 mt-1">Manajemen dan monitoring data pengguna sistem</p>
                </div>
                <button onclick="showComingSoonAlert()" class="inline-flex items-center px-4 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 shadow-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Export Excel
                </button>
            </div>

            <!-- Enhanced Search and Filters -->
            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 mb-6">
                <div class="flex flex-col lg:flex-row lg:items-center gap-4">
                    <!-- Search Input -->
                    <div class="relative flex-1 max-w-md">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <input type="text" 
                            placeholder="Cari nama pengguna atau username..." 
                            class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-lg text-sm placeholder-gray-500 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:outline-none transition-colors">
                    </div>
                    
                    <!-- Filter Section -->
                    <div class="flex flex-col sm:flex-row gap-3">
                        <!-- Username Filter -->
                        <div class="relative">
                            <select class="appearance-none bg-white px-4 py-2.5 pr-8 border border-gray-200 rounded-lg text-sm text-gray-700 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:outline-none transition-colors cursor-pointer hover:border-gray-300">
                                <option value="">Semua Username</option>
                                <option value="ahmad_rizki">ahmad_rizki</option>
                                <option value="siti_nur">siti_nur</option>
                                <option value="budi_santoso">budi_santoso</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-2 pointer-events-none">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </div>

                        <!-- Speed Filter -->
                        <div class="relative">
                            <select class="appearance-none bg-white px-4 py-2.5 pr-8 border border-gray-200 rounded-lg text-sm text-gray-700 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:outline-none transition-colors cursor-pointer hover:border-gray-300">
                                <option value="">Semua Kecepatan</option>
                                <option value="25">25 Mbps</option>
                                <option value="50">50 Mbps</option>
                                <option value="100">100 Mbps</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-2 pointer-events-none">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </div>

                        <!-- Status Filter -->
                        <div class="relative">
                            <select class="appearance-none bg-white px-4 py-2.5 pr-8 border border-gray-200 rounded-lg text-sm text-gray-700 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:outline-none transition-colors cursor-pointer hover:border-gray-300">
                                <option value="">Semua Status</option>
                                <option value="aktif">Aktif</option>
                                <option value="tidak_aktif">Tidak Aktif</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-2 pointer-events-none">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </div>

                        <!-- Reset Filter Button -->
                        <button class="inline-flex items-center px-3 py-2.5 text-sm font-medium text-gray-600 hover:text-gray-800 bg-gray-50 hover:bg-gray-100 border border-gray-200 rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            Reset
                        </button>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="flex flex-wrap items-center gap-4 mt-4 pt-4 border-t border-gray-100">
                    <div class="flex items-center text-sm text-gray-600">
                        <span class="w-2 h-2 bg-blue-500 rounded-full mr-2"></span>
                        <span class="font-medium">Total: </span>
                        <span class="ml-1">3 pengguna</span>
                    </div>
                    <div class="flex items-center text-sm text-gray-600">
                        <span class="w-2 h-2 bg-emerald-500 rounded-full mr-2"></span>
                        <span class="font-medium">Aktif: </span>
                        <span class="ml-1">2 pengguna</span>
                    </div>
                    <div class="flex items-center text-sm text-gray-600">
                        <span class="w-2 h-2 bg-gray-400 rounded-full mr-2"></span>
                        <span class="font-medium">Tidak Aktif: </span>
                        <span class="ml-1">1 pengguna</span>
                    </div>
                </div>
            </div>

            <!-- Data Pengguna Table -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-gray-50/50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Nama
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Username
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Tanggal Daftar
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Kecepatan
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Status
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-50">
                            <tr class="hover:bg-gray-25 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    Ahmad Rizki
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    ahmad_rizki
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    2024-01-15
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    50 Mbps
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-2.5 py-1 text-xs font-medium rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Aktif
                                    </span>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-25 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    Siti Nurhaliza
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    siti_nur
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    2024-01-20
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    100 Mbps
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-2.5 py-1 text-xs font-medium rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Aktif
                                    </span>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-25 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    Budi Santoso
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    budi_santoso
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    2024-02-01
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    25 Mbps
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-2.5 py-1 text-xs font-medium rounded-full bg-gray-50 text-gray-700 border border-gray-200">
                                        Tidak Aktif
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Data PPPoE Section -->
        <div class="mb-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-6">Data PPPoE</h2>
            
            <!-- PPPoE Placeholder -->
            <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-xl p-12 text-center">
                <div class="text-white">
                    <h3 class="text-lg font-medium mb-2">Data PPPoE akan ditampilkan di sini</h3>
                    <p class="text-gray-400">Informasi koneksi PPPoE pengguna</p>
                </div>
            </div>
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
</script>
@endsection
