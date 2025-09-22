<header class="bg-white shadow-sm border-b border-gray-200">
    <div class="px-4 sm:px-6 py-3 sm:py-4">
        <div class="flex items-center justify-between">
            <!-- Page Title -->
            <div class="flex items-center space-x-2 sm:space-x-4 flex-1 min-w-0">
                <!-- Mobile menu spacing -->
                <div class="w-10 lg:w-0 flex-shrink-0"></div>
                <div class="min-w-0 flex-1">
                    <h1 class="text-lg sm:text-xl lg:text-2xl font-semibold text-gray-900 truncate">
                        @yield('page-title', 'Dashboard')
                    </h1>
                    <p class="text-xs sm:text-sm text-gray-600 mt-1 truncate">
                        @yield('page-description', 'Kelola sistem ISP Anda dengan mudah dan efisien')
                    </p>
                </div>
            </div>
            
            <!-- User Profile / Actions -->
            <div class="flex items-center space-x-2 sm:space-x-3 flex-shrink-0">
                <!-- Notification Bell -->
                <div class="relative">
                    <button onclick="showComingSoonAlert()" class="flex items-center justify-center w-8 h-8 sm:w-10 sm:h-10 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors duration-200">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 
                                     14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 
                                     0 00-6-6zm0 16a2 2 0 01-2-2h4a2 2 
                                     0 01-2 2z"/>
                        </svg>
                    </button>
                </div>
                
                <!-- User Avatar & Dropdown -->
                <div class="relative group">
                    <button onclick="toggleUserDropdown()" class="flex items-center justify-center w-8 h-8 sm:w-10 sm:h-10 bg-blue-600 hover:bg-blue-700 rounded-full transition-colors duration-200">
                        <span class="text-white text-xs sm:text-sm font-medium">A</span>
                    </button>
                    
                    <!-- Dropdown Menu -->
                    <div id="userDropdown" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-50 hidden">
                        <div class="px-4 py-2 border-b border-gray-100">
                            <p class="text-sm font-medium text-gray-900">Administrator</p>
                            <p class="text-xs text-gray-500">admin@example.com</p>
                        </div>
                        <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile</a>
                        <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Settings</a>
                        <a href="{{ route('login') }}" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                            <i class="fas fa-sign-out-alt mr-2"></i>Logout
                        </a>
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
        
        function toggleUserDropdown() {
            const dropdown = document.getElementById('userDropdown');
            dropdown.classList.toggle('hidden');
        }
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('userDropdown');
            const button = event.target.closest('button');
            
            if (!button || !button.onclick || button.onclick.toString().indexOf('toggleUserDropdown') === -1) {
                dropdown.classList.add('hidden');
            }
        });
    </script>
</header>
