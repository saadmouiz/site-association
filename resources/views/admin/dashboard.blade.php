@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Dashboard</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-1 overflow-hidden">
                            <p class="text-truncate font-size-14 mb-2">Total Actualités</p>
                            <h4 class="mb-0">{{ \App\Models\News::count() }}</h4>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="avatar-sm rounded-circle bg-primary-subtle">
                                <span class="avatar-title rounded-circle bg-primary text-white font-size-18">
                                    <i class="fas fa-newspaper"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-1 overflow-hidden">
                            <p class="text-truncate font-size-14 mb-2">Actualités Publiées</p>
                            <h4 class="mb-0">{{ \App\Models\News::where('is_published', true)->count() }}</h4>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="avatar-sm rounded-circle bg-success-subtle">
                                <span class="avatar-title rounded-circle bg-success text-white font-size-18">
                                    <i class="fas fa-check-circle"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-1 overflow-hidden">
                            <p class="text-truncate font-size-14 mb-2">Images Carousel</p>
                            <h4 class="mb-0">{{ \App\Models\CarouselImage::count() }}</h4>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="avatar-sm rounded-circle bg-info-subtle">
                                <span class="avatar-title rounded-circle bg-info text-white font-size-18">
                                    <i class="fas fa-images"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-1 overflow-hidden">
                            <p class="text-truncate font-size-14 mb-2">Total Vues</p>
                            <h4 class="mb-0">{{ \App\Models\News::sum('views_count') }}</h4>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="avatar-sm rounded-circle bg-warning-subtle">
                                <span class="avatar-title rounded-circle bg-warning text-white font-size-18">
                                    <i class="fas fa-eye"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent News -->
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Actualités récentes</h5>
                        <a href="{{ route('admin.news.index') }}" class="btn btn-sm btn-outline-primary">
                            Voir tout
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @php
                        $recentNews = \App\Models\News::latest()->take(5)->get();
                    @endphp
                    
                    @if($recentNews->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Titre</th>
                                        <th>Statut</th>
                                        <th>Date</th>
                                        <th>Vues</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentNews as $article)
                                        <tr>
                                            <td>
                                                <a href="{{ route('admin.news.show', $article->id) }}" 
                                                   class="text-decoration-none">
                                                    {{ Str::limit($article->title, 40) }}
                                                </a>
                                            </td>
                                            <td>
                                                @if($article->is_published)
                                                    <span class="badge bg-success">Publié</span>
                                                @else
                                                    <span class="badge bg-warning">Brouillon</span>
                                                @endif
                                            </td>
                                            <td>{{ $article->created_at->format('d/m/Y') }}</td>
                                            <td>{{ $article->views_count }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-newspaper text-muted" style="font-size: 2rem;"></i>
                            <p class="text-muted mt-2">Aucune actualité</p>
                            <a href="{{ route('admin.news.create') }}" class="btn btn-primary btn-sm">
                                Créer une actualité
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-xl-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Actions rapides</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.news.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Nouvelle actualité
                        </a>
                        <a href="{{ route('admin.carousel.create') }}" class="btn btn-outline-primary">
                            <i class="fas fa-image me-2"></i>Ajouter image carousel
                        </a>
                        <a href="{{ route('admin.news.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-list me-2"></i>Gérer les actualités
                        </a>
                        <a href="{{ route('admin.carousel.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-images me-2"></i>Gérer le carousel
                        </a>
                        <a href="{{ route('home') }}" target="_blank" class="btn btn-outline-info">
                            <i class="fas fa-external-link-alt me-2"></i>Voir le site
                        </a>
                    </div>
                </div>
            </div>

            <!-- System Info -->
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Informations système</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="border-end">
                                <h4 class="text-primary">{{ \App\Models\News::where('is_published', true)->count() }}</h4>
                                <p class="text-muted mb-0">Publiées</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <h4 class="text-warning">{{ \App\Models\News::where('is_published', false)->count() }}</h4>
                            <p class="text-muted mb-0">Brouillons</p>
                        </div>
                    </div>
                    <hr>
                    <div class="text-center">
                        <small class="text-muted">
                            <i class="fas fa-clock me-1"></i>
                            Dernière connexion: {{ auth()->user()->updated_at->format('d/m/Y à H:i') }}
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection