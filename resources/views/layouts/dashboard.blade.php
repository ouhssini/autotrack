@extends('layouts.master')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50/30 to-indigo-100/50">
    <!-- Sidebar -->
    <x-sidebar />

    <!-- Mobile Overlay -->
    <div id="overlay" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-40 hidden lg:hidden transition-all duration-300 opacity-0"></div>

    <!-- Main Content Area -->
    <div class="lg:pl-80 transition-all duration-500">
        <!-- Header -->
        <x-topbar />

        <!-- Main Content -->
        <main class="p-6 lg:p-8 xl:p-10">
            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-8 bg-white/80 backdrop-blur-xl border border-green-200 rounded-3xl p-6 shadow-xl animate-slide-in-left">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 rounded-2xl bg-green-100 flex items-center justify-center">
                                <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4 flex-1">
                            <p class="text-base font-bold text-green-800">{{ session('success') }}</p>
                        </div>
                        <button onclick="this.parentElement.parentElement.style.display='none'" class="text-green-600 hover:text-green-800 p-2 rounded-xl hover:bg-green-100 transition-colors">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                            </svg>
                        </button>
                    </div>
                </div>
            @endif

            <!-- Error Messages -->
            @if($errors->any())
                <div class="mb-8 bg-white/80 backdrop-blur-xl border border-red-200 rounded-3xl p-6 shadow-xl">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 rounded-2xl bg-red-100 flex items-center justify-center">
                                <svg class="w-6 h-6 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4 flex-1">
                            <h4 class="text-base font-bold text-red-800 mb-2">Please fix the following errors:</h4>
                            <ul class="text-sm text-red-700 space-y-1">
                                @foreach($errors->all() as $error)
                                    <li>• {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <button onclick="this.parentElement.parentElement.style.display='none'" class="text-red-600 hover:text-red-800 p-2 rounded-xl hover:bg-red-100 transition-colors">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                            </svg>
                        </button>
                    </div>
                </div>
            @endif

            <!-- Content Area -->
            @yield('content-dashboard')
        </main>
    </div>
</div>

<style>
/* Navigation Styles */
.nav-item {
    @apply flex items-center space-x-4 px-4 py-4 text-sm font-medium text-slate-600 rounded-2xl hover:bg-gradient-to-r hover:from-slate-50 hover:to-blue-50 transition-all duration-300 relative group cursor-pointer;
}

.nav-item.active {
    @apply bg-gradient-to-r from-blue-50 via-blue-100/80 to-indigo-50 text-blue-700 shadow-lg ring-1 ring-blue-200/50 transform translate-x-2;
}

.nav-item.active::before {
    content: '';
    @apply absolute left-0 top-1/2 transform -translate-y-1/2 w-1.5 h-8 bg-gradient-to-b from-blue-600 to-indigo-600 rounded-r-full shadow-lg;
}

.nav-item:hover {
    @apply shadow-lg transform translate-x-1 scale-[1.02];
}

.nav-item.active .icon-container {
    @apply bg-gradient-to-br from-blue-500 to-blue-600 text-white shadow-lg;
}

.icon-container {
    @apply flex items-center justify-center w-12 h-12 rounded-2xl bg-slate-100 text-slate-600 group-hover:shadow-xl transition-all duration-300;
}

/* Animations */
@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}

@keyframes slide-in-left {
    from { transform: translateX(-100%); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}

.animate-float {
    animation: float 6s ease-in-out infinite;
}

.animate-slide-in-left {
    animation: slide-in-left 0.3s ease-out;
}

/* Scrollbar */
.sidebar-scroll::-webkit-scrollbar {
    width: 6px;
}

.sidebar-scroll::-webkit-scrollbar-track {
    background: transparent;
}

.sidebar-scroll::-webkit-scrollbar-thumb {
    background: linear-gradient(to bottom, #cbd5e1, #94a3b8);
    border-radius: 3px;
}

.sidebar-scroll::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(to bottom, #94a3b8, #64748b);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenu = document.getElementById('mobile-menu');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    function toggleSidebar() {
        const isHidden = sidebar.classList.contains('-translate-x-full');
        
        if (isHidden) {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden', 'opacity-0');
            overlay.classList.add('opacity-100');
            document.body.classList.add('overflow-hidden');
        } else {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('opacity-0');
            overlay.classList.remove('opacity-100');
            document.body.classList.remove('overflow-hidden');
            
            setTimeout(() => {
                overlay.classList.add('hidden');
            }, 300);
        }
    }

    // Event listeners
    mobileMenu?.addEventListener('click', toggleSidebar);
    overlay?.addEventListener('click', toggleSidebar);

    // Close sidebar on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !sidebar.classList.contains('-translate-x-full')) {
            toggleSidebar();
        }
    });

    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth >= 1024) {
            overlay.classList.add('hidden', 'opacity-0');
            overlay.classList.remove('opacity-100');
            document.body.classList.remove('overflow-hidden');
        }
    });

    // Enhanced navigation interactions
    const navItems = document.querySelectorAll('.nav-item:not(.active)');
    navItems.forEach(item => {
        item.addEventListener('mouseenter', function() {
            this.style.transform = 'translateX(4px) scale(1.02)';
        });
        
        item.addEventListener('mouseleave', function() {
            this.style.transform = 'translateX(0) scale(1)';
        });
    });
});

// User menu toggle
function toggleUserMenu() {
    const menu = document.getElementById('userMenu');
    menu.classList.toggle('hidden');
}

// Close user menu when clicking outside
document.addEventListener('click', function(event) {
    const menu = document.getElementById('userMenu');
    const button = event.target.closest('[onclick="toggleUserMenu()"]');
    
    if (!button && !menu?.contains(event.target)) {
        menu?.classList.add('hidden');
    }
});
</script>
@endsection