@extends('admin.layouts.app')

@section('title', 'Détails de l\'actualité')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Détails de l'actualité</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.news.index') }}">Actualités</a></li>
                        <li class="breadcrumb-item active">Détails</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">{{ $news->title }}</h5>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.news.edit', $news->id) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-edit me-1"></i>Modifier
                            </a>
                            <form action="{{ route('admin.news.destroy', $news->id) }}" method="POST" 
                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette actualité ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash me-1"></i>Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            @if($news->featured_image)
                                <div class="mb-4">
                                    <img src="{{ asset('storage/' . $news->featured_image) }}" 
                                         alt="{{ $news->title }}" 
                                         class="img-fluid rounded" 
                                         style="max-height: 400px; width: 100%; object-fit: cover;">
                                </div>
                            @endif

                            @if($news->excerpt)
                                <div class="mb-4">
                                    <h6 class="text-muted">Résumé</h6>
                                    <p class="lead">{{ $news->excerpt }}</p>
                                </div>
                            @endif

                            <div class="mb-4">
                                <h6 class="text-muted">Contenu</h6>
                                <div class="content">
                                    {!! $news->content !!}
                                </div>
                            </div>

                            @if($news->gallery_images && count($news->gallery_images) > 0)
                                <div class="mb-4">
                                    <h6 class="text-muted">Galerie d'images</h6>
                                    <div class="row">
                                        @foreach($news->gallery_images as $index => $image)
                                            <div class="col-md-3 mb-3">
                                                <img src="{{ asset('storage/' . $image) }}" 
                                                     alt="Galerie {{ $index + 1 }}" 
                                                     class="img-thumbnail w-100" 
                                                     style="height: 150px; object-fit: cover;">
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if($news->video_url || $news->video_file)
                                <div class="mb-4">
                                    <h6 class="text-muted">Vidéo</h6>
                                    @if($news->video_url)
                                        <div class="mb-3">
                                            <a href="{{ $news->video_url }}" target="_blank" class="btn btn-outline-primary">
                                                <i class="fas fa-external-link-alt me-2"></i>Voir la vidéo ({{ parse_url($news->video_url, PHP_URL_HOST) }})
                                            </a>
                                        </div>
                                    @endif
                                    @if($news->video_file)
                                        <div class="mb-3">
                                            <video controls class="w-100" style="max-height: 400px;">
                                                <source src="{{ asset('storage/' . $news->video_file) }}" type="video/mp4">
                                                Votre navigateur ne supporte pas la lecture vidéo.
                                            </video>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="card-title mb-0">Informations</h6>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <strong>Statut:</strong>
                                        @if($news->is_published)
                                            <span class="badge bg-success">Publié</span>
                                        @else
                                            <span class="badge bg-warning">Brouillon</span>
                                        @endif
                                    </div>

                                    <div class="mb-3">
                                        <strong>Auteur:</strong>
                                        <span>{{ $news->author ?? 'Non spécifié' }}</span>
                                    </div>

                                    <div class="mb-3">
                                        <strong>Date de création:</strong>
                                        <span>{{ $news->created_at->format('d/m/Y à H:i') }}</span>
                                    </div>

                                    @if($news->published_at)
                                        <div class="mb-3">
                                            <strong>Date de publication:</strong>
                                            <span>{{ $news->published_at->format('d/m/Y à H:i') }}</span>
                                        </div>
                                    @endif

                                    <div class="mb-3">
                                        <strong>Dernière modification:</strong>
                                        <span>{{ $news->updated_at->format('d/m/Y à H:i') }}</span>
                                    </div>

                                    <div class="mb-3">
                                        <strong>Nombre de vues:</strong>
                                        <span class="badge bg-info">{{ $news->views_count }}</span>
                                    </div>

                                    <div class="mb-3">
                                        <strong>Slug:</strong>
                                        <code>{{ $news->slug }}</code>
                                    </div>

                                    <div class="mb-3">
                                        <strong>Lien public:</strong>
                                        <a href="{{ route('news.show', $news->slug) }}" 
                                           target="_blank" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-external-link-alt me-1"></i>Voir sur le site
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="card mt-3">
                                <div class="card-header">
                                    <h6 class="card-title mb-0">Actions rapides</h6>
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('admin.news.toggle-publish', $news->id) }}" method="POST" class="mb-2">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-{{ $news->is_published ? 'warning' : 'success' }} w-100">
                                            <i class="fas fa-{{ $news->is_published ? 'eye-slash' : 'eye' }} me-1"></i>
                                            {{ $news->is_published ? 'Dépublier' : 'Publier' }}
                                        </button>
                                    </form>

                                    <a href="{{ route('admin.news.edit', $news->id) }}" class="btn btn-sm btn-primary w-100 mb-2">
                                        <i class="fas fa-edit me-1"></i>Modifier
                                    </a>

                                    <form action="{{ route('admin.news.destroy', $news->id) }}" method="POST" 
                                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette actualité ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger w-100">
                                            <i class="fas fa-trash me-1"></i>Supprimer
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
