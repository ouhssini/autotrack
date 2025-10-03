@extends('layouts.dashboard')

@section('title', 'Ajouter un Document')

@section('content-dashboard')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- En-tête de page -->
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 mb-1">Ajouter un Nouveau Document</h1>
                    <p class="text-gray-600">Créer un nouveau document pour le véhicule</p>
                </div>
                <nav class="flex mt-4 sm:mt-0" aria-label="Fil d'Ariane">
                    <ol class="flex items-center space-x-2 text-sm">
                        <li><a href="{{ route('dashboard') }}" class="text-blue-600 hover:text-blue-800">Tableau de bord</a></li>
                        <li class="text-gray-400">/</li>
                        <li><a href="{{ route('papers.index') }}" class="text-blue-600 hover:text-blue-800">Documents</a>
                        </li>
                        <li class="text-gray-400">/</li>
                        <li class="text-gray-900">Ajouter un Document</li>
                    </ol>
                </nav>
            </div>
        </div>

        <!-- Contenu principal -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 rounded-t-lg">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-blue-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <h2 class="text-lg font-semibold text-gray-900">Informations du Document</h2>
                    </div>
                    <a href="{{ route('papers.index') }}"
                        class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z"
                                clip-rule="evenodd"></path>
                        </svg>
                        Retour
                    </a>
                </div>
            </div>

            <div class="p-6">
                <form action="{{ route('papers.store') }}" method="POST" class="space-y-6" enctype="multipart/form-data">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="vehicle_id" class="block text-sm font-semibold text-gray-700 mb-2">
                                Véhicule <span class="text-red-500">*</span>
                            </label>
                            <select
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('vehicle_id') border-red-500 @enderror"
                                id="vehicle_id" name="vehicle_id" required>
                                <option value="">Sélectionner un véhicule</option>
                                @foreach ($vehicles ?? [] as $vehicle)
                                    <option value="{{ $vehicle->id }}"
                                        {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                        {{ $vehicle->plate_number }} - {{ $vehicle->brand }} {{ $vehicle->model }}
                                    </option>
                                @endforeach
                            </select>
                            @error('vehicle_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="type_id" class="block text-sm font-semibold text-gray-700 mb-2">
                                Type de Document <span class="text-red-500">*</span>
                            </label>
                            <select
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('type_id') border-red-500 @enderror"
                                id="type_id" name="type_id" required>
                                <option value="">Sélectionner un type de document</option>
                                @foreach ($types ?? [] as $type)
                                    <option value="{{ $type->id }}"
                                        {{ old('type_id') == $type->id ? 'selected' : '' }}>
                                        {{ $type->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('type_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="issue_date" class="block text-sm font-semibold text-gray-700 mb-2">
                                Date d'émission <span class="text-red-500">*</span>
                            </label>
                            <input type="date"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('issue_date') border-red-500 @enderror"
                                id="issue_date" name="issue_date" value="{{ old('issue_date') }}" required>
                            @error('issue_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="expiry_date" class="block text-sm font-semibold text-gray-700 mb-2">
                                Date d'expiration <span class="text-red-500">*</span>
                            </label>
                            <input type="date"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('expiry_date') border-red-500 @enderror"
                                id="expiry_date" name="expiry_date" value="{{ old('expiry_date') }}" required>
                            @error('expiry_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="notes" class="block text-sm font-semibold text-gray-700 mb-2">
                                Notes
                            </label>
                            <textarea
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('notes') border-red-500 @enderror"
                                id="notes" name="notes" rows="4" placeholder="Saisir des notes supplémentaires">{{ old('notes') }}</textarea>
                            @error('notes')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    {{-- téléchargement de fichiers --}}
                    <div class="md:col-span-2">
                        <label for="attachments" class="block text-sm font-semibold text-gray-700 mb-2">
                            Fichiers du Document
                        </label>
                        <input type="file"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('attachments.*') border-red-500 @enderror"
                            id="attachments" name="attachments[]" multiple accept=".pdf,.jpg,.jpeg,.png">
                        <p class="mt-1 text-sm text-gray-500">Vous pouvez sélectionner plusieurs fichiers. Formats supportés : PDF, JPG,
                            JPEG, PNG</p>
                        @error('attachments')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Actions du formulaire -->
                    <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                        <a href="{{ route('papers.index') }}"
                            class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            Annuler
                        </a>
                        <button type="submit"
                            class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M7.707 10.293a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 11.586V6a1 1 0 10-2 0v5.586l-1.293-1.293z">
                                </path>
                            </svg>
                            Enregistrer le Document
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
