@extends('layouts.dashboard')

@section('title', 'Détails du Document - ' . $paper->document_number)

@section('content-dashboard')
    <div class="container mx-auto px-4">
        <!-- En-tête de page -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-800 mb-4 sm:mb-0">
                <i class="fas fa-file-alt mr-2"></i> Détails du Document
            </h1>
            <div class="flex space-x-2">
                <a href="{{ route('papers.edit', $paper) }}"
                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-md text-sm shadow-md transition duration-200">
                    <i class="fas fa-edit mr-1"></i> Modifier
                </a>
                <a href="javascript:history.back()"
                    class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md text-sm shadow-md transition duration-200">
                    <i class="fas fa-arrow-left mr-1"></i> Retour
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Carte d'informations du document -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-md mb-6">
                    <div class="border-b border-gray-200 px-6 py-4 flex items-center justify-between">
                        <h6 class="text-lg font-semibold text-blue-600">
                            <i class="fas fa-info-circle mr-2"></i> Informations du Document
                        </h6>

                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Type de Document</label>
                                <div class="text-gray-900">
                                    @if ($paper->type)
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">{{ $paper->type->name }}</span>
                                    @else
                                        {{ $paper->document_type ?? 'N/A' }}
                                    @endif
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Numéro de Document</label>
                                <div class="text-gray-900 font-semibold"># {{ $paper->id }}</div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Date d'Émission</label>
                                <div class="text-gray-900">
                                    @if ($paper->issue_date)
                                        <i class="fas fa-calendar-alt text-gray-400 mr-2"></i>
                                        {{ $paper->issue_date->format('d M Y') }}
                                    @else
                                        <span class="text-gray-500">Non spécifiée</span>
                                    @endif
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Date d'Expiration</label>
                                <div class="text-gray-900">
                                    @if ($paper->expiry_date)
                                        <i class="fas fa-calendar-times text-gray-400 mr-2"></i>
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                          @if ($paper->expiry_date->isPast()) bg-red-100 text-red-800
                                            @elseif($paper->expiry_date->between(now(), now()->addDays(30)))
            bg-yellow-100 text-yellow-800
                                             @else
            bg-green-100 text-green-800 @endif">
                                            {{ $paper->expiry_date->format('d M Y') }}
                                        </span>

                                        @if ($paper->expiry_date->isPast())
                                            <small class="block text-red-600 mt-1">
                                                Expiré {{ $paper->expiry_date->diffForHumans() }}
                                            </small>
                                        @else
                                            <small class="block text-yellow-600 mt-1">
                                                Expire {{ $paper->expiry_date->diffForHumans() }}
                                            </small>
                                        @endif
                                    @else
                                        <span class="text-gray-500">Aucune date d'expiration</span>
                                    @endif

                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Statut</label>
                                <div>
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                    {{ $paper->status === 'active' ? 'bg-green-100 text-green-800' : ($paper->status === 'expired' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800') }}">
                                        <i
                                            class="fas fa-{{ $paper->status === 'active' ? 'check-circle' : ($paper->status === 'expired' ? 'times-circle' : 'pause-circle') }} mr-1"></i>
                                        @if($paper->status === 'active')
                                            Actif
                                        @elseif($paper->status === 'expired')
                                            Expiré
                                        @else
                                            {{ ucfirst($paper->status) }}
                                        @endif
                                    </span>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Créé le</label>
                                <div class="text-gray-900">
                                    <i class="fas fa-clock text-gray-400 mr-2"></i>
                                    {{ $paper->created_at->format('d M Y') }}
                                </div>
                            </div>
                        </div>

                        @if ($paper->notes)
                            <div class="mt-6">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Notes</label>
                                <div class="bg-gray-50 p-4 rounded-md border-l-4 border-blue-500">
                                    {{ $paper->notes }}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Section Pièces jointes -->
                <div class="bg-white rounded-lg shadow-md">
                    <!-- En-tête -->
                    <div class="border-b border-gray-200 px-6 py-4">
                        <h6 class="text-lg font-semibold text-blue-600 flex items-center">
                            <!-- SVG trombone -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-blue-600" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 12.79V8a5 5 0 00-9.9-1h-.1M3 15a4 4 0 004 4h9a4 4 0 004-4V8" />
                            </svg>
                            Pièces Jointes
                            <span
                                class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800 ml-2">
                                {{ $paper->attachments->count() }}
                            </span>
                        </h6>
                    </div>

                    <!-- Corps -->
                    <div class="p-6">
                        @if ($paper->attachments && $paper->attachments->count() > 0)
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach ($paper->attachments as $attachment)
                                    <div
                                        class="bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition duration-200 border-l-4 border-l-blue-500">
                                        <div class="p-4 text-center">

                                            <!-- Aperçu -->
                                            <div class="mb-3">
                                                @if ($attachment->is_image)
                                                    <!-- Utiliser le composant modal Alpine -->
                                                    <x-attachment-preview :url="$attachment->url" :name="$attachment->file_name" />
                                                @else
                                                    <div class="text-center">
                                                        <!-- Icônes types de fichiers -->
                                                        @if ($attachment->extension === 'pdf')
                                                            <!-- Icône PDF -->
                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                class="h-12 w-12 text-red-500 mx-auto" fill="none"
                                                                viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2" d="M12 4v16m8-8H4" />
                                                            </svg>
                                                        @else
                                                            <!-- Icône fichier générique -->
                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                class="h-12 w-12 text-blue-500 mx-auto" fill="none"
                                                                viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M7 7h10M7 11h10M7 15h6m5-10v12a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h8l4 4z" />
                                                            </svg>
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>

                                            <!-- Informations -->
                                            <h6 class="font-semibold text-gray-900 mb-2">
                                                {{ Str::limit($attachment->file_name, 20) }}
                                            </h6>
                                            <p class="text-sm text-gray-500 mb-3">
                                                @if ($attachment->size_in_kb)
                                                    {{ $attachment->size_in_kb }} Ko <br>
                                                @endif
                                                <span
                                                    class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                    {{ strtoupper($attachment->extension) }}
                                                </span>
                                            </p>

                                            <!-- Actions -->
                                            <div class="flex justify-center space-x-2">
                                                <!-- Bouton Voir -->
                                                <a href="{{ $attachment->url }}" target="_blank"
                                                    class="px-3 py-1 text-sm border border-blue-500 text-blue-500 hover:bg-blue-50 rounded-md transition duration-200 flex items-center justify-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                                        viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                </a>

                                                <!-- Bouton Télécharger -->
                                                <a href="{{ $attachment->url }}" download="{{ $attachment->file_name }}"
                                                    class="px-3 py-1 text-sm border border-green-500 text-green-500 hover:bg-green-50 rounded-md transition duration-200 flex items-center justify-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4" />
                                                    </svg>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8">
                                <!-- SVG état vide -->
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-300 mx-auto mb-4"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <h6 class="text-lg text-gray-600 mb-2">Aucune pièce jointe trouvée</h6>
                                <p class="text-gray-500">Ce document n'a aucun fichier attaché.</p>
                            </div>
                        @endif
                    </div>
                </div>

            </div>

            <!-- Barre latérale informations véhicule -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md mb-6">
                    <div class="border-b border-gray-200 px-6 py-4">
                        <h6 class="text-lg font-semibold text-blue-600">
                            <i class="fas fa-car mr-2"></i> Véhicule Associé
                        </h6>
                    </div>
                    <div class="p-6">
                        @if ($paper->vehicle)
                            <div class="text-center mb-4">
                                <i class="fas fa-car text-4xl text-blue-600 mb-3"></i>
                            </div>

                            <div class="text-center mb-4">
                                <h5 class="text-lg font-semibold text-gray-900">
                                    {{ $paper->vehicle->make }} {{ $paper->vehicle->model }}
                                </h5>
                                <p class="text-gray-500">{{ $paper->vehicle->year }}</p>
                            </div>

                            <div class="border-t border-gray-200 pt-4">
                                <div class="grid grid-cols-2 gap-4 text-center">
                                    <div class="border-r border-gray-200">
                                        <div class="mb-2">
                                            <i class="fas fa-id-card text-gray-400"></i>
                                        </div>
                                        <small class="block text-gray-500 text-sm">Plaque d'Immatriculation</small>
                                        <strong class="text-gray-900">{{ $paper->vehicle->license_plate }}</strong>
                                    </div>
                                    <div>
                                        <div class="mb-2">
                                            <i class="fas fa-palette text-gray-400"></i>
                                        </div>
                                        <small class="block text-gray-500 text-sm">Couleur</small>
                                        <strong class="text-gray-900">{{ $paper->vehicle->color }}</strong>
                                    </div>
                                </div>
                            </div>

                            @if ($paper->vehicle->vin)
                                <div class="border-t border-gray-200 pt-4 mt-4">
                                    <small class="block text-gray-500 text-sm mb-1">Numéro VIN</small>
                                    <code class="text-sm bg-gray-100 px-2 py-1 rounded">{{ $paper->vehicle->vin }}</code>
                                </div>
                            @endif

                            <div class="mt-4">
                                <a href="{{ route('vehicles.show', $paper->vehicle) }}"
                                    class="w-full inline-flex justify-center items-center px-4 py-2 border border-blue-500 text-blue-500 hover:bg-blue-50 rounded-md transition duration-200">
                                    <i class="fas fa-external-link-alt mr-2"></i> Voir les Détails du Véhicule
                                </a>
                            </div>
                        @else
                            <div class="text-center py-8">
                                <i class="fas fa-car text-6xl text-gray-300 mb-4"></i>
                                <h6 class="text-lg text-gray-600 mb-2">Aucun Véhicule Associé</h6>
                                <p class="text-gray-500 text-sm">Ce document n'est lié à aucun véhicule.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Actions Rapides -->
                <div class="bg-white rounded-lg shadow-md">
                    <div class="border-b border-gray-200 px-6 py-4">
                        <h6 class="text-lg font-semibold text-blue-600">Actions Rapides</h6>
                    </div>
                    <div class="p-6 space-y-3">
                        <a href="{{ route('papers.edit', $paper) }}"
                            class="w-full bg-yellow-500 hover:bg-yellow-600 text-white py-2 px-4 rounded-md text-center inline-block transition duration-200">
                            <i class="fas fa-edit mr-2"></i> Modifier le Document
                        </a>
                        <form action="{{ route('papers.destroy', $paper) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="w-full bg-red-500 hover:bg-red-600 text-white py-2 px-4 rounded-md text-center inline-block transition duration-200"
                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce document ?');">
                                <i class="fas fa-trash mr-2"></i> Supprimer le Document
                            </button>
                        </form>

                        <a href="{{ route('papers.index') }}"
                            class="w-full bg-gray-500 hover:bg-gray-600 text-white py-2 inline-block my-2 px-4 rounded-md text-center inline-block transition duration-200">
                            <i class="fas fa-arrow-left mr-2"></i> Retour aux Documents
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function toggleDropdown(dropdownId) {
            const dropdown = document.getElementById(dropdownId);
            if (dropdown.classList.contains('hidden')) {
                dropdown.classList.remove('hidden');
            } else {
                dropdown.classList.add('hidden');
            }
        }

        // Fermer le dropdown en cliquant à l'extérieur
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('paperDropdown');
            const button = event.target.closest('button');

            if (!button || !button.onclick?.toString().includes('toggleDropdown')) {
                dropdown.classList.add('hidden');
            }
        });

        // Masquer automatiquement les alertes après 5 secondes
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.opacity = '0';
                alert.style.transition = 'opacity 0.5s';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    </script>
@endpush
