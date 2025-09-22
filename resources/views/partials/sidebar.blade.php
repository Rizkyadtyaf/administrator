<!-- Sidebar untuk desktop -->
<div class="admin-sidebar fixed inset-y-0 left-0 z-50 bg-gray-800 shadow-lg transform -translate-x-full lg:translate-x-0 transition-all duration-300 ease-in-out" id="sidebar" style="width: 16rem;">
    <div class="flex flex-col h-full">
        <!-- Logo / Brand -->
        <div class="flex items-center justify-between px-6 h-20 bg-gray-900">
            <div class="flex items-center space-x-3">
                <button type="button" 
                        class="w-10 h-10 bg-gray-700 rounded-lg flex items-center justify-center flex-shrink-0 hover:bg-gray-600 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-gray-500" 
                        id="logo-toggle-button">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"/>
                    </svg>
                </button>
                <h1 class="sidebar-text text-xl font-bold text-white transition-opacity duration-300">ISP Admin</h1>
            </div>
            
            <!-- Desktop Toggle Button -->
            <button type="button" 
                    class="sidebar-toggle hidden lg:flex items-center justify-center p-1.5 rounded-md text-gray-400 hover:text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-gray-500 transition-all duration-300 z-10" 
                    id="desktop-toggle-button">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                </svg>
            </button>
        </div>
        
        <!-- Navigation Menu -->
        <nav class="flex-1 px-4 py-4 space-y-2">
            <!-- Dashboard Menu -->
            <a href="{{ route('dashboard') }}" 
               class="nav-item flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 hover:text-white transition-colors duration-200 focus-ring
                      {{ request()->routeIs('dashboard') ? 'bg-gray-700 text-white' : '' }}">
                <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v6H8V5z"/>
                </svg>
                <span class="sidebar-text transition-opacity duration-300">Dashboard</span>
            </a>
            
            <!-- Kelola Pengguna Menu -->
            <a href="{{ route('kelola-pengguna') }}" 
               class="nav-item flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 hover:text-white transition-colors duration-200 focus-ring
                      {{ request()->routeIs('kelola-pengguna') ? 'bg-gray-700 text-white' : '' }}">
                <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                </svg>
                <span class="sidebar-text transition-opacity duration-300">Kelola Pengguna</span>
            </a>
            
            <!-- Kelola Response Menu -->
            <a href="{{ route('kelola-response') }}" 
               class="nav-item flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 hover:text-white transition-colors duration-200 focus-ring
                      {{ request()->routeIs('kelola-response') ? 'bg-gray-700 text-white' : '' }}">
                <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
                <span class="sidebar-text transition-opacity duration-300">Kelola Response</span>
            </a>
            
            <!-- Kelola Report Menu -->
            <a href="{{ route('kelola-report') }}" 
               class="nav-item flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 hover:text-white transition-colors duration-200 focus-ring
                      {{ request()->routeIs('kelola-report') ? 'bg-gray-700 text-white' : '' }}">
                <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span class="sidebar-text transition-opacity duration-300">Kelola Report</span>
            </a>
            
            <!-- Pengaturan Menu -->
            <a href="{{ route('pengaturan') }}" 
               class="nav-item flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 hover:text-white transition-colors duration-200 focus-ring
                      {{ request()->routeIs('pengaturan') ? 'bg-gray-700 text-white' : '' }}">
                <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span class="sidebar-text transition-opacity duration-300">Pengaturan</span>
            </a>
        </nav>
        
        <!-- Logout Button di bagian bawah -->
        <div class="px-4 py-4 border-t border-gray-700">
            <a href="{{ route('login') }}" 
               class="nav-item flex items-center px-4 py-3 text-red-400 rounded-lg hover:bg-red-900 hover:text-red-200 transition-colors duration-200 focus-ring">
                <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                <span class="sidebar-text transition-opacity duration-300">Logout</span>
            </a>
        </div>
    </div>
</div>

<!-- Overlay untuk mobile -->
<div class="fixed inset-0 z-40 bg-gray-600 bg-opacity-75 lg:hidden hidden" id="sidebar-overlay"></div>

<!-- Mobile menu button -->
<div class="lg:hidden fixed top-4 left-4 z-50">
    <button type="button" 
            class="inline-flex items-center justify-center p-2 rounded-md text-gray-700 bg-white shadow-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-gray-500" 
            id="mobile-menu-button">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
    </button>
</div>
