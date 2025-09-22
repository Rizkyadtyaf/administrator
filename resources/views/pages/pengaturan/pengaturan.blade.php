@extends('layouts.app')

@section('page-title', 'Pengaturan')
@section('page-description', 'Konfigurasi pesan dan API sistem')

@section('content')
<div class="w-full mx-auto px-4 sm:px-6 lg:px-8 font-sans bg-blue-100/50 rounded-xl p-6 sm:p-8">
    <!-- Tab Navigation -->
    <div class="mb-8">
        <div class="flex space-x-4 mb-6">
            <!-- Tab Pesan Template -->
            <button onclick="switchTab('pesan-template')" id="tab-pesan-template" 
                    class="tab-button flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 font-medium active-tab shadow-md">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
                Pesan Template
            </button>
            
            <!-- Tab API Settings -->
            <button onclick="switchTab('api-settings')" id="tab-api-settings" 
                    class="tab-button flex items-center px-6 py-3 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors duration-200 font-medium shadow-md">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                API Settings
            </button>
        </div>
    </div>
    
    <!-- Tab Content: Pesan Template -->
    <div id="content-pesan-template" class="tab-content">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Pesan Tagihan -->
            <div class="bg-slate-700 rounded-xl p-6 text-white shadow-lg border border-slate-600/30">
                <div class="flex items-center mb-4">
                    <svg class="w-6 h-6 mr-3 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <h3 class="text-xl font-semibold">Pesan Tagihan</h3>
                </div>
                
                <div class="space-y-4">
                    <!-- Pesan Tagihan Sukses -->
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Pesan Tagihan Sukses</label>
                        <textarea class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none" 
                                  rows="3" 
                                  placeholder="Masukkan pesan tagihan sukses...">Terima kasih! Pembayaran Anda telah berhasil diproses. Layanan internet akan segera aktif.</textarea>
                    </div>
                    
                    <!-- Pesan Tagihan Pending -->
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Pesan Tagihan Pending</label>
                        <textarea class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none" 
                                  rows="3" 
                                  placeholder="Masukkan pesan tagihan pending...">Pembayaran Anda sedang diproses. Mohon tunggu konfirmasi dalam 1x24 jam.</textarea>
                    </div>
                    
                    <!-- Save Button -->
                    <button onclick="showComingSoonAlert()" class="w-full mt-6 px-4 py-3 bg-gray-600 hover:bg-gray-500 text-white font-medium rounded-lg transition-colors duration-200">
                        Simpan Pesan Tagihan
                    </button>
                </div>
            </div>
            
            <!-- Pesan Gangguan -->
            <div class="bg-slate-700 rounded-xl p-6 text-white shadow-lg border border-slate-600/30">
                <div class="flex items-center mb-4">
                    <svg class="w-6 h-6 mr-3 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <h3 class="text-xl font-semibold">Pesan Gangguan</h3>
                </div>
                
                <div class="space-y-4">
                    <!-- Template Pesan Gangguan -->
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Template Pesan Gangguan</label>
                        <textarea class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none" 
                                  rows="3" 
                                  placeholder="Masukkan template pesan gangguan...">Maaf, terjadi gangguan pada koneksi internet Anda. Tim teknis sedang menangani masalah ini.</textarea>
                    </div>
                    
                    <!-- Save Button -->
                    <button onclick="showComingSoonAlert()" class="w-full mt-6 px-4 py-3 bg-gray-600 hover:bg-gray-500 text-white font-medium rounded-lg transition-colors duration-200">
                        Simpan Pesan Gangguan
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Tab Content: API Settings -->
    <div id="content-api-settings" class="tab-content hidden">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Payment Gateway API -->
            <div class="bg-white rounded-xl p-6 border border-gray-200">
                <div class="mb-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Payment Gateway API</h3>
                    <p class="text-gray-600 text-sm">Konfigurasi API untuk payment gateway</p>
                </div>
                
                <div class="space-y-4">
                    <!-- API Key -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">API Key</label>
                        <div class="relative">
                            <input type="password" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                                   value="sk_test_abcdefghijklmnop123456789" 
                                   readonly>
                        </div>
                    </div>
                    
                    <!-- Webhook URL -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Webhook URL</label>
                        <input type="url" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                               value="https://admin.isp.com/api/webhook" 
                               readonly>
                    </div>
                    
                    <!-- Environment -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Environment</label>
                        <div class="relative">
                            <select onchange="handleEnvironmentChange()" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent appearance-none cursor-pointer">
                                <option value="sandbox" selected>Sandbox</option>
                                <option value="production">Production</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Save Button -->
                    <button onclick="showComingSoonAlert()" class="w-full mt-6 px-4 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-200">
                        Simpan Konfigurasi Payment
                    </button>
                </div>
            </div>
            
            <!-- Winbox API -->
            <div class="bg-white rounded-xl p-6 border border-gray-200">
                <div class="mb-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Winbox API</h3>
                    <p class="text-gray-600 text-sm">Konfigurasi API untuk Winbox/RouterOS</p>
                </div>
                
                <div class="space-y-4">
                    <!-- Router IP Address -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Router IP Address</label>
                        <input type="text" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                               value="192.168.1.1" 
                               readonly>
                    </div>
                    
                    <!-- Username -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                        <input type="text" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                               value="admin" 
                               readonly>
                    </div>
                    
                    <!-- Password -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                        <input type="password" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                               placeholder="Masukkan password..." 
                               value="password123">
                    </div>
                    
                    <!-- API Port -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">API Port</label>
                        <input type="number" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                               value="8728" 
                               readonly>
                    </div>
                    
                    <!-- Test & Save Button -->
                    <button onclick="showComingSoonAlert()" class="w-full mt-6 px-4 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-200">
                        Test Koneksi & Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function switchTab(tabName) {
        // Hide all tab contents
        const tabContents = document.querySelectorAll('.tab-content');
        tabContents.forEach(content => {
            content.classList.add('hidden');
        });
        
        // Reset all tab buttons to inactive state
        const tabButtons = document.querySelectorAll('.tab-button');
        tabButtons.forEach(button => {
            button.classList.remove('active-tab');
            button.classList.remove('bg-blue-600', 'bg-blue-700', 'bg-gray-600', 'bg-gray-700');
            button.classList.add('bg-gray-600');
        });
        
        // Show selected tab content
        document.getElementById('content-' + tabName).classList.remove('hidden');
        
        // Add active class to selected tab button
        const activeButton = document.getElementById('tab-' + tabName);
        activeButton.classList.add('active-tab');
        // Both tabs should be blue when active
        activeButton.classList.remove('bg-gray-600');
        activeButton.classList.add('bg-blue-600');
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

    function handleEnvironmentChange() {
        const environmentSelect = event.target;
        const selectedValue = environmentSelect.value;
        const selectedText = environmentSelect.options[environmentSelect.selectedIndex].text;
        
        // Show confirmation notification
        Swal.fire({
            title: 'Environment Changed!',
            text: `Environment berubah ke: ${selectedText}`,
            icon: 'success',
            timer: 2000,
            showConfirmButton: false
        });
    }
</script>

<style>
    .active-tab {
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        transform: translateY(-1px);
        transition: all 0.2s ease-in-out;
    }
    
    .tab-button:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }
</style>
@endsection
