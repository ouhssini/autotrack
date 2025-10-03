@extends('layouts.dashboard')


@section('title')
    @yield('title-settings', 'Paramètres')
@endsection

@section('content-dashboard')
    {{-- settings-sidebar --}}
    <div class="flex">

        <aside class="w-80 bg-white border-r border-gray-200">
            <div class="p-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Paramètres</h2>
                <nav class="space-y-2">
                    <a 
                    disabled 
                    class="block px-4 py-2 rounded-lg text-gray-700 hover:bg-gray-100 @if (request()->routeIs('settings')) bg-gray-100 font-semibold @endif">
                        Général
                    </a>

                    <a href="{{ route('password.change') }}"
                        class="block px-4 py-2 rounded-lg text-gray-700 hover:bg-gray-100 @if (request()->routeIs('password.change')) bg-gray-100 font-semibold @endif">
                        Changer le mot de passe
                    </a>
                    <a 
                        disabled    
                    class="cursor-default block px-4 py-2 rounded-lg text-gray-700 hover:bg-gray-100 @if (request()->routeIs('email.change')) bg-gray-100 font-semibold @endif">
                        Changer l'email
                    </a>
                </nav>
            </div>
        </aside>

        <div class="px-6 flex-1">
            @yield('content-settings')
        </div>

    </div>
@endsection
