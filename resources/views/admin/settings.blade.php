@extends('admin.layouts.app')

@section('title', 'Paramètres - Administration Al Amal')
@section('page-title', 'Paramètres')
@section('page-description', 'Configuration du site')

@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-xl font-semibold text-gray-900 mb-4">Configuration du Site</h2>
    <p class="text-gray-600 mb-6">Gérez les paramètres généraux de votre site web.</p>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="border border-gray-200 rounded-lg p-4">
            <h3 class="font-semibold text-gray-900 mb-2">Informations Générales</h3>
            <p class="text-sm text-gray-600 mb-4">Nom du site, description, coordonnées</p>
            <button class="text-primary-600 hover:text-primary-700 text-sm font-medium">
                Configurer →
            </button>
        </div>
        
        <div class="border border-gray-200 rounded-lg p-4">
            <h3 class="font-semibold text-gray-900 mb-2">Réseaux Sociaux</h3>
            <p class="text-sm text-gray-600 mb-4">Liens vers vos profils sociaux</p>
            <button class="text-primary-600 hover:text-primary-700 text-sm font-medium">
                Configurer →
            </button>
        </div>
        
        <div class="border border-gray-200 rounded-lg p-4">
            <h3 class="font-semibold text-gray-900 mb-2">SEO et Métadonnées</h3>
            <p class="text-sm text-gray-600 mb-4">Optimisation pour les moteurs de recherche</p>
            <button class="text-primary-600 hover:text-primary-700 text-sm font-medium">
                Configurer →
            </button>
        </div>
        
        <div class="border border-gray-200 rounded-lg p-4">
            <h3 class="font-semibold text-gray-900 mb-2">Sauvegarde</h3>
            <p class="text-sm text-gray-600 mb-4">Sauvegarder les données du site</p>
            <button class="text-primary-600 hover:text-primary-700 text-sm font-medium">
                Sauvegarder →
            </button>
        </div>
    </div>
</div>
@endsection

