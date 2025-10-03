@extends('layouts.dashboard')
@section('title', 'Tableau de bord')

@section('content-dashboard')
    <div class="p-6">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Tableau de bord des véhicules</h1>
            <p class="mt-2 text-gray-600">Vue d'ensemble de tous les véhicules et de leurs documents.</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
            <!-- Total Vehicles -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-blue-500 rounded-md flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                                </path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Total véhicules</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_vehicles'] }}</p>
                    </div>
                </div>
            </div>

            <!-- Total Types -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-green-500 rounded-md flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                </path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Total types</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_types'] }}</p>
                    </div>
                </div>
            </div>

            <!-- Total Papers -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-purple-500 rounded-md flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Total documents</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_papers'] }}</p>
                    </div>
                </div>
            </div>

            <!-- Total Categories -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-yellow-500 rounded-md flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                                </path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Catégories</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_categories'] }}</p>
                    </div>
                </div>
            </div>

            <!-- Expiring Soon -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-red-500 rounded-md flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Expirent bientôt</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $stats['expiring_soon'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Latest Vehicles -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Derniers véhicules</h3>
                </div>
                <div class="p-6">
                    @if ($stats['latest_vehicles']->count() > 0)
                        <div class="space-y-4">
                            @foreach ($stats['latest_vehicles'] as $vehicle)
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                    <div>
                                        <h4 class="font-medium text-gray-900">{{ $vehicle->model . '-' . $vehicle->brand }}
                                        </h4>
                                        <p class="text-sm text-gray-500">{{ $vehicle->category->name ?? 'Aucune catégorie' }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm text-gray-500">{{ $vehicle->created_at->format('d M Y') }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('vehicles.index') }}"
                                class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                Voir tous les véhicules →
                            </a>
                        </div>
                    @else
                        <p class="text-gray-500">Aucun véhicule trouvé.</p>
                    @endif
                </div>
            </div>

            <!-- Latest Papers -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Derniers documents</h3>
                </div>
                <div class="p-6">
                    @if ($stats['latest_papers']->count() > 0)
                        <div class="space-y-4">
                            @foreach ($stats['latest_papers'] as $paper)
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                    <div>
                                        <h4 class="font-medium text-gray-900">{{ $paper->type->name ?? 'Type inconnu' }}
                                        </h4>
                                        <p class="text-sm text-gray-500">{{ $paper->vehicle->model ?? 'Aucun véhicule' }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm text-gray-500">Expire le :
                                            {{ $paper->expiry_date ? $paper->expiry_date->format('d M Y') : 'N/A' }}</p>
                                        @if ($paper->status === 'expiring_soon')
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                Expire bientôt
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('papers.index') }}"
                                class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                Voir tous les documents →
                            </a>
                        </div>
                    @else
                        <p class="text-gray-500">Aucun document trouvé.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
