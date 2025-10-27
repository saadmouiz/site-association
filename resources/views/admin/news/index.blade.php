@extends('admin.layouts.app')

@section('title', 'Gestion des actualités')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Gestion des actualités</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Actualités</li>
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
                        <h5 class="card-title mb-0">Liste des actualités</h5>
                        <a href="{{ route('admin.news.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Nouvelle actualité
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if($news->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Titre</th>
                                        <th>Auteur</th>
                                        <th>Statut</th>
                                        <th>Vues</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($news as $article)
                                        <tr>
                                            <td>
                                                @if($article->featured_image)
                                                    <img src="{{ asset('storage/' . $article->featured_image) }}" 
                                                         alt="{{ $article->title }}" 
                                                         class="img-thumbnail" 
                                                         style="width: 60px; height: 45px; object-fit: cover;">
                                                @else
                                                    <div class="bg-light d-flex align-items-center justify-content-center" 
                                                         style="width: 60px; height: 45px;">
                                                        <i class="fas fa-image text-muted"></i>
                                                    </div>
                                                @endif
                                            </td>
                                            <td>
                                                <div>
                                                    <strong>{{ Str::limit($article->title, 50) }}</strong>
                                                    @if($article->excerpt)
                                                        <br><small class="text-muted">{{ Str::limit($article->excerpt, 60) }}</small>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>{{ $article->author ?? 'Non spécifié' }}</td>
                                            <td>
                                                @if($article->is_published)
                                                    <span class="badge bg-success">Publié</span>
                                                @else
                                                    <span class="badge bg-warning">Brouillon</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-info">{{ $article->views_count }}</span>
                                            </td>
                                            <td>
                                                <div>
                                                    <small class="text-muted">
                                                        Créé: {{ $article->created_at->format('d/m/Y') }}
                                                    </small>
                                                    @if($article->published_at)
                                                        <br><small class="text-muted">
                                                            Publié: {{ $article->published_at->format('d/m/Y') }}
                                                        </small>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.news.show', $article) }}" 
                                                       class="btn btn-sm btn-outline-info" title="Voir">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('admin.news.edit', $article) }}" 
                                                       class="btn btn-sm btn-outline-primary" title="Modifier">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('admin.news.toggle-publish', $article) }}" 
                                                          method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" 
                                                                class="btn btn-sm btn-outline-{{ $article->is_published ? 'warning' : 'success' }}"
                                                                title="{{ $article->is_published ? 'Dépublier' : 'Publier' }}">
                                                            <i class="fas fa-{{ $article->is_published ? 'eye-slash' : 'eye' }}"></i>
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('admin.news.destroy', $article) }}" 
                                                          method="POST" 
                                                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette actualité ?')"
                                                          class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $news->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-newspaper text-muted" style="font-size: 3rem;"></i>
                            <h5 class="mt-3 text-muted">Aucune actualité</h5>
                            <p class="text-muted">Commencez par créer votre première actualité.</p>
                            <a href="{{ route('admin.news.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Créer une actualité
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection