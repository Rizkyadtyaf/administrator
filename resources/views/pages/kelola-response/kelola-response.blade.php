@extends('layouts.app', ['title' => 'Kelola Response - Web Administrator'])

@section('page-title', 'Kelola Response')
@section('page-description', 'Monitor gangguan, pembayaran, dan tiket pengaduan')

@section('content')
<div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 xl:px-12 bg-blue-100/50 rounded-xl p-6 sm:p-8 font-sans">
    <!-- Tab Navigation -->
    <div class="mb-8">
        <div class="flex space-x-1 bg-gray-200 rounded-lg p-1">
            <button onclick="switchTab('gangguan')" 
                    id="tab-gangguan" 
                    class="flex-1 flex items-center justify-center px-4 py-2 text-sm font-medium rounded-md transition-all duration-200 bg-white text-gray-900 shadow-sm cursor-pointer">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Gangguan
            </button>
            <button onclick="switchTab('pembayaran')" 
                    id="tab-pembayaran" 
                    class="flex-1 flex items-center justify-center px-4 py-2 text-sm font-medium rounded-md transition-all duration-200 text-gray-600 hover:text-gray-900 cursor-pointer">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                </svg>
                Pembayaran
            </button>
            <button onclick="switchTab('tiket')" 
                    id="tab-tiket" 
                    class="flex-1 flex items-center justify-center px-4 py-2 text-sm font-medium rounded-md transition-all duration-200 text-gray-600 hover:text-gray-900 cursor-pointer">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
                Tiket
            </button>
        </div>
    </div>

    <!-- Tab Content: Gangguan -->
    <div id="content-gangguan" class="tab-content">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-semibold text-gray-900">Data Gangguan Realtime</h2>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                <span class="w-2 h-2 bg-red-500 rounded-full mr-2 animate-pulse"></span>
                Live
            </span>
        </div>

        <!-- Gangguan Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Username</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Durasi</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        <tr class="hover:bg-gray-50 border-l-4 border-red-300 transition-all duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">ahmad_rizki</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-25 14:30</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-red-50 text-red-700 border border-red-200">
                                    PPPoE Tidak Aktif
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2 jam</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button onclick="showComingSoonAlert()" class="inline-flex items-center px-3 py-1 bg-blue-600 text-white text-xs font-medium rounded-md hover:bg-blue-700 transition-colors">
                                    Tangani
                                </button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50 border-l-4 border-red-300 transition-all duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">siti_nur</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-25 13:15</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-red-50 text-red-700 border border-red-200">
                                    PPPoE Tidak Aktif
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">30 menit</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button onclick="showComingSoonAlert()" class="inline-flex items-center px-3 py-1 bg-blue-600 text-white text-xs font-medium rounded-md hover:bg-blue-700 transition-colors">
                                    Tangani
                                </button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50 border-l-4 border-amber-300 transition-all duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">budi_santoso</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-25 12:45</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                                    Koneksi Lambat
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">1 jam</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button onclick="showComingSoonAlert()" class="inline-flex items-center px-3 py-1 bg-blue-600 text-white text-xs font-medium rounded-md hover:bg-blue-700 transition-colors">
                                    Tangani
                                </button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50 border-l-4 border-red-300 transition-all duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">dewi_lestari</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-25 11:20</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-red-50 text-red-700 border border-red-200">
                                    PPPoE Tidak Aktif
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">45 menit</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button onclick="showComingSoonAlert()" class="inline-flex items-center px-3 py-1 bg-blue-600 text-white text-xs font-medium rounded-md hover:bg-blue-700 transition-colors">
                                    Tangani
                                </button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50 border-l-4 border-orange-300 transition-all duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">rudi_hartono</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-25 10:55</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-orange-50 text-orange-700 border border-orange-200">
                                    DNS Error
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">3 jam</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button onclick="showComingSoonAlert()" class="inline-flex items-center px-3 py-1 bg-blue-600 text-white text-xs font-medium rounded-md hover:bg-blue-700 transition-colors">
                                    Tangani
                                </button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50 border-l-4 border-red-300 transition-all duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">maya_sari</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-25 10:30</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-red-50 text-red-700 border border-red-200">
                                    PPPoE Tidak Aktif
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">20 menit</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button onclick="showComingSoonAlert()" class="inline-flex items-center px-3 py-1 bg-blue-600 text-white text-xs font-medium rounded-md hover:bg-blue-700 transition-colors">
                                    Tangani
                                </button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50 border-l-4 border-amber-300 transition-all duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">andi_wijaya</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-25 09:45</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                                    Koneksi Lambat
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">4 jam</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button onclick="showComingSoonAlert()" class="inline-flex items-center px-3 py-1 bg-blue-600 text-white text-xs font-medium rounded-md hover:bg-blue-700 transition-colors">
                                    Tangani
                                </button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50 border-l-4 border-red-300 transition-all duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">lina_putri</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-25 09:15</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-red-50 text-red-700 border border-red-200">
                                    PPPoE Tidak Aktif
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">1 jam</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button onclick="showComingSoonAlert()" class="inline-flex items-center px-3 py-1 bg-blue-600 text-white text-xs font-medium rounded-md hover:bg-blue-700 transition-colors">
                                    Tangani
                                </button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50 border-l-4 border-orange-300 transition-all duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">tono_prasetyo</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-25 08:50</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-orange-50 text-orange-700 border border-orange-200">
                                    DNS Error
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2 jam</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button onclick="showComingSoonAlert()" class="inline-flex items-center px-3 py-1 bg-blue-600 text-white text-xs font-medium rounded-md hover:bg-blue-700 transition-colors">
                                    Tangani
                                </button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50 border-l-4 border-amber-300 transition-all duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">indah_sari</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-25 08:20</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                                    Koneksi Lambat
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">5 jam</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button onclick="showComingSoonAlert()" class="inline-flex items-center px-3 py-1 bg-blue-600 text-white text-xs font-medium rounded-md hover:bg-blue-700 transition-colors">
                                    Tangani
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    <!-- Tab Content: Pembayaran -->
    <div id="content-pembayaran" class="tab-content hidden">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-semibold text-gray-900">Data Pembayaran</h2>
            <div class="flex gap-2">
                <button class="inline-flex items-center px-3 py-1 border border-gray-300 rounded-md text-xs font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                    Filter Pending
                </button>
                <button class="inline-flex items-center px-3 py-1 border border-gray-300 rounded-md text-xs font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                    Filter Sukses
                </button>
            </div>
        </div>

        <!-- Pembayaran Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Username</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Tagihan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        <tr class="hover:bg-gray-50 border-l-4 border-amber-300 transition-all duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">budi_santoso</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp 150.000</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                                    Pending
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-25</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button onclick="showComingSoonAlert()" class="text-blue-600 hover:text-blue-900 text-sm font-medium transition-colors">
                                    Lihat Rincian
                                </button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50 border-l-4 border-emerald-300 transition-all duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">ahmad_rizki</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp 200.000</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Sukses
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-24</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button onclick="showComingSoonAlert()" class="text-blue-600 hover:text-blue-900 text-sm font-medium transition-colors">
                                    Lihat Rincian
                                </button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50 border-l-4 border-emerald-300 transition-all duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">siti_nur</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp 175.000</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Sukses
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-24</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button onclick="showComingSoonAlert()" class="text-blue-600 hover:text-blue-900 text-sm font-medium transition-colors">
                                    Lihat Rincian
                                </button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50 border-l-4 border-amber-300 transition-all duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">dewi_lestari</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp 125.000</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                                    Pending
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-24</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button onclick="showComingSoonAlert()" class="text-blue-600 hover:text-blue-900 text-sm font-medium transition-colors">
                                    Lihat Rincian
                                </button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50 border-l-4 border-emerald-300 transition-all duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">rudi_hartono</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp 250.000</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Sukses
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-23</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button onclick="showComingSoonAlert()" class="text-blue-600 hover:text-blue-900 text-sm font-medium transition-colors">
                                    Lihat Rincian
                                </button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50 border-l-4 border-red-300 transition-all duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">maya_sari</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp 180.000</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-red-50 text-red-700 border border-red-200">
                                    Gagal
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-23</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button onclick="showComingSoonAlert()" class="text-blue-600 hover:text-blue-900 text-sm font-medium transition-colors">
                                    Lihat Rincian
                                </button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50 border-l-4 border-amber-300 transition-all duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">andi_wijaya</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp 160.000</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                                    Pending
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-23</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button onclick="showComingSoonAlert()" class="text-blue-600 hover:text-blue-900 text-sm font-medium transition-colors">
                                    Lihat Rincian
                                </button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50 border-l-4 border-emerald-300 transition-all duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">lina_putri</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp 195.000</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Sukses
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-22</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button onclick="showComingSoonAlert()" class="text-blue-600 hover:text-blue-900 text-sm font-medium transition-colors">
                                    Lihat Rincian
                                </button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50 border-l-4 border-amber-300 transition-all duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">tono_prasetyo</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp 140.000</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                                    Pending
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-22</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button onclick="showComingSoonAlert()" class="text-blue-600 hover:text-blue-900 text-sm font-medium transition-colors">
                                    Lihat Rincian
                                </button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50 border-l-4 border-emerald-300 transition-all duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">indah_sari</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp 220.000</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Sukses
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-22</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button onclick="showComingSoonAlert()" class="text-blue-600 hover:text-blue-900 text-sm font-medium transition-colors">
                                    Lihat Rincian
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    <!-- Tab Content: Tiket -->
    <div id="content-tiket" class="tab-content hidden">
        <div class="mb-6">
            <h2 class="text-xl font-semibold text-gray-900">Tiket Pengaduan</h2>
        </div>

        <!-- Tiket Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Username</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subjek</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        <tr class="hover:bg-gray-50 border-l-4 border-amber-300 transition-all duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">siti_nur</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Internet lambat</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                                    Open
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-25</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button onclick="showComingSoonAlert()" class="inline-flex items-center px-3 py-1 bg-blue-600 text-white text-xs font-medium rounded-md hover:bg-blue-700 transition-colors">
                                    Balas
                                </button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50 border-l-4 border-emerald-300 transition-all duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">ahmad_rizki</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Tidak bisa akses website</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Resolved
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-24</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button onclick="showComingSoonAlert()" class="inline-flex items-center px-3 py-1 bg-blue-600 text-white text-xs font-medium rounded-md hover:bg-blue-700 transition-colors">
                                    Balas
                                </button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50 border-l-4 border-amber-300 transition-all duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">budi_santoso</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Gangguan koneksi malam hari</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                                    Open
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-24</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button onclick="showComingSoonAlert()" class="inline-flex items-center px-3 py-1 bg-blue-600 text-white text-xs font-medium rounded-md hover:bg-blue-700 transition-colors">
                                    Balas
                                </button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50 border-l-4 border-blue-300 transition-all duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">dewi_lestari</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Request upgrade paket</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-blue-50 text-blue-700 border border-blue-200">
                                    In Progress
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-23</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button onclick="showComingSoonAlert()" class="inline-flex items-center px-3 py-1 bg-blue-600 text-white text-xs font-medium rounded-md hover:bg-blue-700 transition-colors">
                                    Balas
                                </button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50 border-l-4 border-emerald-300 transition-all duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">rudi_hartono</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Masalah DNS tidak resolve</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Resolved
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-23</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button onclick="showComingSoonAlert()" class="inline-flex items-center px-3 py-1 bg-blue-600 text-white text-xs font-medium rounded-md hover:bg-blue-700 transition-colors">
                                    Balas
                                </button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50 border-l-4 border-amber-300 transition-all duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">maya_sari</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Permintaan instalasi baru</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                                    Open
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-22</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button onclick="showComingSoonAlert()" class="inline-flex items-center px-3 py-1 bg-blue-600 text-white text-xs font-medium rounded-md hover:bg-blue-700 transition-colors">
                                    Balas
                                </button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50 border-l-4 border-blue-300 transition-all duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">andi_wijaya</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Komplain tagihan bulanan</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-blue-50 text-blue-700 border border-blue-200">
                                    In Progress
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-22</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button onclick="showComingSoonAlert()" class="inline-flex items-center px-3 py-1 bg-blue-600 text-white text-xs font-medium rounded-md hover:bg-blue-700 transition-colors">
                                    Balas
                                </button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50 border-l-4 border-amber-300 transition-all duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">lina_putri</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">WiFi sering disconnect</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                                    Open
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-21</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button onclick="showComingSoonAlert()" class="inline-flex items-center px-3 py-1 bg-blue-600 text-white text-xs font-medium rounded-md hover:bg-blue-700 transition-colors">
                                    Balas
                                </button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50 border-l-4 border-emerald-300 transition-all duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">tono_prasetyo</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Pertanyaan tentang paket unlimited</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Resolved
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-21</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button onclick="showComingSoonAlert()" class="inline-flex items-center px-3 py-1 bg-blue-600 text-white text-xs font-medium rounded-md hover:bg-blue-700 transition-colors">
                                    Balas
                                </button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50 border-l-4 border-blue-300 transition-all duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">indah_sari</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Kecepatan tidak sesuai paket</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-blue-50 text-blue-700 border border-blue-200">
                                    In Progress
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-20</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button onclick="showComingSoonAlert()" class="inline-flex items-center px-3 py-1 bg-blue-600 text-white text-xs font-medium rounded-md hover:bg-blue-700 transition-colors">
                                    Balas
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script>
function switchTab(tabName) {
    // Hide all tab contents
    const contents = document.querySelectorAll('.tab-content');
    contents.forEach(content => content.classList.add('hidden'));
    
    // Show selected tab content
    document.getElementById('content-' + tabName).classList.remove('hidden');
    
    // Update tab button styles
    const buttons = document.querySelectorAll('[id^="tab-"]');
    buttons.forEach(button => {
        button.className = 'flex-1 flex items-center justify-center px-4 py-2 text-sm font-medium rounded-md transition-all duration-200 text-gray-600 hover:text-gray-900';
    });
    
    // Activate selected tab button
    document.getElementById('tab-' + tabName).className = 'flex-1 flex items-center justify-center px-4 py-2 text-sm font-medium rounded-md transition-all duration-200 bg-white text-gray-900 shadow-sm';
}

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
