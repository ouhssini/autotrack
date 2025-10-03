<aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-72 bg-white/95 backdrop-blur-xl shadow-2xl border-r border-slate-200/50 transform -translate-x-full transition-all duration-300 ease-in-out lg:translate-x-0 flex flex-col">
    <!-- Logo -->
    <div class="flex items-center h-20 px-6 border-b border-slate-200/60 bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-700 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-blue-600/20 to-transparent"></div>
        <div class="flex items-center space-x-3 relative z-10">
            <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center shadow-xl border border-white/20">
                <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.22.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"/>
                </svg>
            </div>
            <div>
                <span class="text-xl font-bold text-white tracking-tight">AutoTrack</span>
                <p class="text-xs text-blue-100 font-medium">Gestion de Véhicules</p>
            </div>
        </div>
    </div>

    <!-- Main Navigation -->
    <nav class="flex-1 p-4 space-y-3 overflow-y-auto scrollbar-thin scrollbar-thumb-slate-300 scrollbar-track-transparent hover:scrollbar-thumb-slate-400">
        <div class="space-y-2">
            <p class="px-3 text-xs font-bold text-slate-500 uppercase tracking-wider mb-4">Menu Principal</p>
            
            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-4 px-4 py-3 text-sm font-medium {{ request()->routeIs('dashboard') ? 'text-blue-700 bg-gradient-to-r from-blue-50 via-blue-100 to-indigo-50 shadow-lg ring-1 ring-blue-200/50 before:content-[\'\'] before:absolute before:left-0 before:top-1/2 before:transform before:-translate-y-1/2 before:w-1.5 before:h-8 before:bg-gradient-to-b before:from-blue-600 before:to-indigo-600 before:rounded-r-full before:shadow-lg' : 'text-slate-700 hover:bg-gradient-to-r hover:from-slate-50 hover:to-slate-100' }} rounded-2xl transition-all duration-200 relative group cursor-pointer hover:shadow-md hover:translate-x-1">
                <div class="flex items-center justify-center w-10 h-10 rounded-xl {{ request()->routeIs('dashboard') ? 'bg-gradient-to-br from-blue-500 to-blue-600 text-white shadow-lg' : 'bg-slate-100 text-slate-600 group-hover:bg-gradient-to-br group-hover:from-blue-500 group-hover:to-blue-600 group-hover:text-white' }} transition-all duration-200 group-hover:shadow-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
                <span class="font-semibold">Tableau de Bord</span>
                @if(request()->routeIs('dashboard'))
                    <div class="ml-auto">
                        <div class="w-2 h-2 bg-blue-600 rounded-full animate-pulse"></div>
                    </div>
                @endif
            </a>

            <!-- Vehicles -->
            <a href="{{ route('vehicles.index') }}" class="flex items-center space-x-4 px-4 py-3 text-sm font-medium {{ request()->routeIs('vehicles.*') ? 'text-blue-700 bg-gradient-to-r from-blue-50 via-blue-100 to-indigo-50 shadow-lg ring-1 ring-blue-200/50' : 'text-slate-700 hover:bg-gradient-to-r hover:from-slate-50 hover:to-slate-100' }} rounded-2xl transition-all duration-200 relative group cursor-pointer hover:shadow-md hover:translate-x-1">
                <div class="flex items-center justify-center w-10 h-10 rounded-xl {{ request()->routeIs('vehicles.*') ? 'bg-gradient-to-br from-emerald-500 to-emerald-600 text-white shadow-lg' : 'bg-slate-100 text-slate-600 group-hover:bg-gradient-to-br group-hover:from-emerald-500 group-hover:to-emerald-600 group-hover:text-white' }} transition-all duration-200 group-hover:shadow-lg">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.22.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"/>
                    </svg>
                </div>
                <span class="font-semibold">Véhicules</span>
               
            </a>

            <!-- papers -->
            <a href="{{ route('papers.index') }}" class="flex items-center space-x-4 px-4 py-3 text-sm font-medium {{ request()->routeIs('papers.*') ? 'text-blue-700 bg-gradient-to-r from-blue-50 via-blue-100 to-indigo-50 shadow-lg ring-1 ring-blue-200/50' : 'text-slate-700 hover:bg-gradient-to-r hover:from-slate-50 hover:to-slate-100' }} rounded-2xl transition-all duration-200 relative group cursor-pointer hover:shadow-md hover:translate-x-1">
                <div class="flex items-center justify-center w-10 h-10 rounded-xl {{ request()->routeIs('papers.*') ? 'bg-gradient-to-br from-emerald-500 to-emerald-600 text-white shadow-lg' : 'bg-slate-100 text-slate-600 group-hover:bg-gradient-to-br group-hover:from-emerald-500 group-hover:to-emerald-600 group-hover:text-white' }} transition-all duration-200 group-hover:shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <span class="font-semibold">Documents</span>
               
            </a>

            <!-- Categories -->
            <a href="{{ route('categories.index') }}" class="flex items-center space-x-4 px-4 py-3 text-sm font-medium {{ request()->routeIs('categories.*') ? 'text-blue-700 bg-gradient-to-r from-blue-50 via-blue-100 to-indigo-50 shadow-lg ring-1 ring-blue-200/50' : 'text-slate-700 hover:bg-gradient-to-r hover:from-slate-50 hover:to-slate-100' }} rounded-2xl transition-all duration-200 relative group cursor-pointer hover:shadow-md hover:translate-x-1">
                <div class="flex items-center justify-center w-10 h-10 rounded-xl {{ request()->routeIs('categories.*') ? 'bg-gradient-to-br from-purple-500 to-purple-600 text-white shadow-lg' : 'bg-slate-100 text-slate-600 group-hover:bg-gradient-to-br group-hover:from-purple-500 group-hover:to-purple-600 group-hover:text-white' }} transition-all duration-200 group-hover:shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                </div>
                <span class="font-semibold">Catégories</span>
            </a>

            <!-- Document Types -->
            <a href="{{ route('types.index') }}" class="flex items-center space-x-4 px-4 py-3 text-sm font-medium {{ request()->routeIs('types.*') ? 'text-blue-700 bg-gradient-to-r from-blue-50 via-blue-100 to-indigo-50 shadow-lg ring-1 ring-blue-200/50' : 'text-slate-700 hover:bg-gradient-to-r hover:from-slate-50 hover:to-slate-100' }} rounded-2xl transition-all duration-200 relative group cursor-pointer hover:shadow-md hover:translate-x-1">
                <div class="flex items-center justify-center w-10 h-10 rounded-xl {{ request()->routeIs('types.*') ? 'bg-gradient-to-br from-orange-500 to-orange-600 text-white shadow-lg' : 'bg-slate-100 text-slate-600 group-hover:bg-gradient-to-br group-hover:from-orange-500 group-hover:to-orange-600 group-hover:text-white' }} transition-all duration-200 group-hover:shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <span class="font-semibold">Types de Documents</span>
            </a>
        </div>
    </nav>

    <!-- Bottom System Actions -->
    <div class="p-4 border-t border-slate-200/60 bg-slate-50/50 space-y-2">
        <p class="px-3 text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Système</p>
        
        <!-- Settings -->
        <a href="{{ route('settings') }}" class="flex items-center space-x-4 px-4 py-3 text-sm font-medium {{ request()->routeIs('settings') ? 'text-blue-700 bg-gradient-to-r from-blue-50 via-blue-100 to-indigo-50 shadow-lg ring-1 ring-blue-200/50' : 'text-slate-700 hover:bg-gradient-to-r hover:from-slate-100 hover:to-slate-200' }} rounded-2xl transition-all duration-200 relative group cursor-pointer hover:shadow-md hover:translate-x-1">
            <div class="flex items-center justify-center w-10 h-10 rounded-xl {{ request()->routeIs('settings') ? 'bg-gradient-to-br from-slate-500 to-slate-600 text-white shadow-lg' : 'bg-slate-100 text-slate-600 group-hover:bg-gradient-to-br group-hover:from-slate-500 group-hover:to-slate-600 group-hover:text-white' }} transition-all duration-200 group-hover:shadow-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <span class="font-semibold">Paramètres</span>
        </a>

        <!-- Logout -->
        <form method="POST" action="{{ route('logout') }}" class="w-full">
            @csrf
            <button type="submit" class="w-full flex items-center space-x-4 px-4 py-3 text-sm font-medium text-slate-700 rounded-2xl hover:bg-gradient-to-r hover:from-red-50 hover:to-red-100 hover:text-red-700 transition-all duration-200 relative group cursor-pointer hover:shadow-md hover:translate-x-1">
                <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-slate-100 text-slate-600 group-hover:bg-gradient-to-br group-hover:from-red-500 group-hover:to-red-600 group-hover:text-white transition-all duration-200 group-hover:shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </div>
                <span class="font-semibold">Déconnexion</span>
            </button>
        </form>
    </div>
</aside>