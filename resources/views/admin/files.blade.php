@extends('admin.layouts.app')

@section('title', 'Gestionnaire de Fichiers - Administration Al Amal')
@section('page-title', 'Gestionnaire de Fichiers')
@section('page-description', 'Gérer les médias et fichiers du site')

@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-xl font-semibold text-gray-900 mb-4">Gestionnaire de Fichiers</h2>
    <p class="text-gray-600 mb-6">Gérez les images, vidéos et autres fichiers du site.</p>
    
    <!-- Upload Area -->
    <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center mb-6">
        <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-4"></i>
        <h3 class="text-lg font-medium text-gray-900 mb-2">Télécharger des Fichiers</h3>
        <p class="text-gray-600 mb-4">Glissez-déposez vos fichiers ici ou cliquez pour sélectionner</p>
        <button class="inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-md hover:bg-primary-700 transition-colors">
            <i class="fas fa-plus mr-2"></i>Sélectionner des Fichiers
        </button>
    </div>
    
    <!-- Files Grid -->
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
        @if(isset($files) && count($files) > 0)
            @foreach($files as $file)
                <div class="border border-gray-200 rounded-lg p-3 hover:shadow-md transition-shadow">
                    <div class="aspect-square bg-gray-100 rounded mb-2 flex items-center justify-center">
                        @if(Str::contains($file, ['.jpg', '.jpeg', '.png', '.gif', '.webp']))
                            <img src="{{ asset('storage/' . $file) }}" 
                                 alt="Image" 
                                 class="w-full h-full object-cover rounded">
                        @else
                            <i class="fas fa-file text-2xl text-gray-400"></i>
                        @endif
                    </div>
                    <p class="text-xs text-gray-600 truncate" title="{{ basename($file) }}">
                        {{ basename($file) }}
                    </p>
                    <div class="flex justify-between items-center mt-2">
                        <button class="text-blue-600 hover:text-blue-700 text-xs">
                            <i class="fas fa-copy"></i>
                        </button>
                        <button class="text-red-600 hover:text-red-700 text-xs">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            @endforeach
        @else
            <div class="col-span-full text-center py-8">
                <i class="fas fa-folder-open text-4xl text-gray-300 mb-4"></i>
                <p class="text-gray-500">Aucun fichier trouvé</p>
            </div>
        @endif
    </div>
</div>
@endsection

