{{-- Card Statistik dengan Glassmorphism Effect - Improved Text Contrast --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6 lg:mb-8">
      <!-- Card 1: Total Pengguna -->
      <div class="backdrop-blur-xl bg-gradient-to-br from-blue-900/70 to-blue-950/80 border border-blue-500/40 rounded-xl p-4 sm:p-6 text-white relative overflow-hidden shadow-2xl hover:shadow-3xl transition-all duration-300 min-h-[180px] sm:min-h-[200px] hover:from-blue-800/80 hover:to-blue-900/90 hover:border-blue-400/50 before:absolute before:inset-0 before:bg-gradient-to-br before:from-blue-300/5 before:to-transparent before:pointer-events-none">
          <div class="flex flex-col h-full relative z-10">
              <div class="flex items-center mb-4">
                  <svg class="w-5 h-5 text-blue-200 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                  </svg>
                  <span class="text-sm text-blue-50 font-medium">Total Pengguna</span>
              </div>
              <div class="mb-3">
                  <span class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white drop-shadow-sm">2,847</span>
              </div>
              <div class="flex-1 flex items-end">
                  <!-- Mini Chart -->
                  <div class="w-full h-12 mb-3">
                      <svg class="w-full h-full" viewBox="0 0 120 40">
                          <polyline 
                              fill="none" 
                              stroke="#60A5FA" 
                              stroke-width="2" 
                              points="0,35 20,30 40,25 60,20 80,15 100,10 120,8"
                              opacity="0.9"
                          />
                          <circle cx="120" cy="8" r="2" fill="#60A5FA"/>
                      </svg>
                  </div>
              </div>
              <div class="text-sm">
                  <span class="text-blue-200 font-semibold">+12%</span>
                  <span class="text-blue-50 ml-1">dari bulan lalu</span>
              </div>
          </div>
      </div>
      
      <!-- Card 2: Total PPPoE Aktif -->
      <div class="backdrop-blur-xl bg-gradient-to-br from-emerald-900/70 to-emerald-950/80 border border-emerald-500/40 rounded-xl p-4 sm:p-6 text-white relative overflow-hidden shadow-2xl hover:shadow-3xl transition-all duration-300 min-h-[180px] sm:min-h-[200px] hover:from-emerald-800/80 hover:to-emerald-900/90 hover:border-emerald-400/50 before:absolute before:inset-0 before:bg-gradient-to-br before:from-emerald-300/5 before:to-transparent before:pointer-events-none">
          <div class="flex flex-col h-full relative z-10">
              <div class="flex items-center mb-4">
                  <svg class="w-5 h-5 text-emerald-200 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"/>
                  </svg>
                  <span class="text-sm text-emerald-50 font-medium">Total PPPoE Aktif</span>
              </div>
              <div class="mb-3">
                  <span class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white drop-shadow-sm">2,234</span>
              </div>
              <div class="flex-1 flex items-end">
                  <!-- Mini Chart -->
                  <div class="w-full h-12 mb-3">
                      <svg class="w-full h-full" viewBox="0 0 120 40">
                          <polyline 
                              fill="none" 
                              stroke="#34D399" 
                              stroke-width="2" 
                              points="0,30 20,28 40,25 60,22 80,18 100,15 120,12"
                              opacity="0.9"
                          />
                          <circle cx="120" cy="12" r="2" fill="#34D399"/>
                      </svg>
                  </div>
              </div>
              <div class="text-sm">
                  <span class="text-emerald-200 font-semibold">+5%</span>
                  <span class="text-emerald-50 ml-1">dari bulan lalu</span>
              </div>
          </div>
      </div>
      
      <!-- Card 3: Total PPPoE Tidak Aktif -->
      <div class="backdrop-blur-xl bg-gradient-to-br from-red-900/70 to-red-950/80 border border-red-500/40 rounded-xl p-4 sm:p-6 text-white relative overflow-hidden shadow-2xl hover:shadow-3xl transition-all duration-300 min-h-[180px] sm:min-h-[200px] hover:from-red-800/80 hover:to-red-900/90 hover:border-red-400/50 before:absolute before:inset-0 before:bg-gradient-to-br before:from-red-300/5 before:to-transparent before:pointer-events-none">
          <div class="flex flex-col h-full relative z-10">
              <div class="flex items-center mb-4">
                  <svg class="w-5 h-5 text-red-200 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-12.728 12.728m0-12.728l12.728 12.728"/>
                  </svg>
                  <span class="text-sm text-red-50 font-medium">Total PPPoE Tidak Aktif</span>
              </div>
              <div class="mb-3">
                  <span class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white drop-shadow-sm">613</span>
              </div>
              <div class="flex-1 flex items-end">
                  <!-- Mini Chart - Declining -->
                  <div class="w-full h-12 mb-3">
                      <svg class="w-full h-full" viewBox="0 0 120 40">
                          <polyline 
                              fill="none" 
                              stroke="#F87171" 
                              stroke-width="2" 
                              points="0,10 20,12 40,15 60,18 80,22 100,28 120,32"
                              opacity="0.9"
                          />
                          <circle cx="120" cy="32" r="2" fill="#F87171"/>
                      </svg>
                  </div>
              </div>
              <div class="text-sm">
                  <span class="text-red-200 font-semibold">-8%</span>
                  <span class="text-red-50 ml-1">dari bulan lalu</span>
              </div>
          </div>
      </div>
      
      <!-- Card 4: Total Pembayaran Pending -->
      <div class="backdrop-blur-xl bg-gradient-to-br from-amber-900/70 to-amber-950/80 border border-amber-500/40 rounded-xl p-4 sm:p-6 text-white relative overflow-hidden shadow-2xl hover:shadow-3xl transition-all duration-300 min-h-[180px] sm:min-h-[200px] hover:from-amber-800/80 hover:to-amber-900/90 hover:border-amber-400/50 before:absolute before:inset-0 before:bg-gradient-to-br before:from-amber-300/5 before:to-transparent before:pointer-events-none">
          <div class="flex flex-col h-full relative z-10">
              <div class="flex items-center mb-4">
                  <svg class="w-5 h-5 text-amber-200 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                  </svg>
                  <span class="text-sm text-amber-50 font-medium">Total Pembayaran Pending</span>
              </div>
              <div class="mb-3">
                  <span class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white drop-shadow-sm">156</span>
              </div>
              <div class="flex-1 flex items-end">
                  <!-- Mini Chart - Rising -->
                  <div class="w-full h-12 mb-3">
                      <svg class="w-full h-full" viewBox="0 0 120 40">
                          <polyline 
                              fill="none" 
                              stroke="#FBBF24" 
                              stroke-width="2" 
                              points="0,38 20,35 40,30 60,25 80,18 100,12 120,6"
                              opacity="0.9"
                          />
                          <circle cx="120" cy="6" r="2" fill="#FBBF24"/>
                      </svg>
                  </div>
              </div>
              <div class="text-sm">
                  <span class="text-amber-200 font-semibold">+23%</span>
                  <span class="text-amber-50 ml-1">dari bulan lalu</span>
              </div>
          </div>
      </div>
  </div>
  