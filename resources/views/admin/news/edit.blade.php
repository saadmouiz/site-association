@extends('admin.layouts.app')

@section('title', 'Modifier l\'actualité')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Modifier l'actualité</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.news.index') }}">Actualités</a></li>
                        <li class="breadcrumb-item active">Modifier</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Modifier l'actualité</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.news.update', $news->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="title" class="form-label">Titre <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                           id="title" name="title" value="{{ old('title', $news->title) }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="excerpt" class="form-label">Résumé</label>
                                    <textarea class="form-control @error('excerpt') is-invalid @enderror" 
                                              id="excerpt" name="excerpt" rows="3" 
                                              placeholder="Court résumé de l'actualité...">{{ old('excerpt', $news->excerpt) }}</textarea>
                                    @error('excerpt')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="content" class="form-label">Contenu <span class="text-danger">*</span></label>
                                    <textarea class="form-control tinymce @error('content') is-invalid @enderror" 
                                              id="content" name="content" rows="10" required>{{ old('content', $news->content) }}</textarea>
                                    @error('content')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                @if($news->featured_image)
                                    <div class="mb-3">
                                        <label class="form-label">Image principale actuelle</label>
                                        <div class="text-center">
                                            <img src="{{ asset('storage/' . $news->featured_image) }}" 
                                                 alt="{{ $news->title }}" 
                                                 class="img-thumbnail" 
                                                 style="max-width: 200px; max-height: 150px;">
                                        </div>
                                        <div class="form-check mt-2">
                                            <input class="form-check-input" type="checkbox" id="remove_image" name="remove_image" value="1">
                                            <label class="form-check-label text-danger" for="remove_image">
                                                Supprimer l'image actuelle
                                            </label>
                                        </div>
                                    </div>
                                @endif

                                <div class="mb-3">
                                    <label for="featured_image" class="form-label">
                                        {{ $news->featured_image ? 'Nouvelle image principale' : 'Image principale' }}
                                    </label>
                                    <input type="file" class="form-control @error('featured_image') is-invalid @enderror" 
                                           id="featured_image" name="featured_image" accept="image/*">
                                    @error('featured_image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Formats acceptés: JPG, PNG, GIF, WebP. Taille max: 2MB</div>
                                </div>

                                @if($news->gallery_images && count($news->gallery_images) > 0)
                                    <div class="mb-4">
                                        <label class="form-label">Galerie actuelle</label>
                                        <div class="row">
                                            @foreach($news->gallery_images as $index => $image)
                                                <div class="col-md-4 mb-2">
                                                    <div class="position-relative">
                                                        <img src="{{ asset('storage/' . $image) }}" 
                                                             alt="Galerie {{ $index + 1 }}" 
                                                             class="img-thumbnail w-100" 
                                                             style="height: 100px; object-fit: cover;">
                                                        <div class="form-check position-absolute top-0 end-0 m-1">
                                                            <input class="form-check-input" type="checkbox" 
                                                                   name="remove_gallery_images[]" 
                                                                   value="{{ $image }}" 
                                                                   id="remove_gallery_{{ $index }}">
                                                            <label class="form-check-label text-danger" for="remove_gallery_{{ $index }}">
                                                                <i class="fas fa-times"></i>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                <div class="mb-3">
                                    <label for="gallery_images" class="form-label">Ajouter des images à la galerie</label>
                                    <input type="file" class="form-control @error('gallery_images.*') is-invalid @enderror" 
                                           id="gallery_images" name="gallery_images[]" accept="image/*" multiple>
                                    @error('gallery_images.*')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Sélectionnez plusieurs images. Formats acceptés: JPG, PNG, GIF, WebP. Taille max: 2MB par image</div>
                                </div>

                                @if($news->video_file)
                                    <div class="mb-4">
                                        <label class="form-label">Vidéo actuelle</label>
                                        <div class="text-center">
                                            <video controls class="img-thumbnail" style="max-width: 200px; max-height: 150px;">
                                                <source src="{{ asset('storage/' . $news->video_file) }}" type="video/mp4">
                                                Votre navigateur ne supporte pas la lecture vidéo.
                                            </video>
                                        </div>
                                        <div class="form-check mt-2">
                                            <input class="form-check-input" type="checkbox" id="remove_video_file" name="remove_video_file" value="1">
                                            <label class="form-check-label text-danger" for="remove_video_file">
                                                Supprimer la vidéo actuelle
                                            </label>
                                        </div>
                                    </div>
                                @endif

                                <div class="mb-3">
                                    <label for="video_url" class="form-label">URL vidéo (YouTube, Vimeo, etc.)</label>
                                    <input type="url" class="form-control @error('video_url') is-invalid @enderror" 
                                           id="video_url" name="video_url" value="{{ old('video_url', $news->video_url) }}" 
                                           placeholder="https://www.youtube.com/watch?v=...">
                                    @error('video_url')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Lien vers une vidéo YouTube, Vimeo ou autre plateforme</div>
                                </div>

                                <div class="mb-3">
                                    <label for="video_file" class="form-label">
                                        {{ $news->video_file ? 'Nouveau fichier vidéo' : 'Fichier vidéo' }}
                                    </label>
                                    <input type="file" class="form-control @error('video_file') is-invalid @enderror" 
                                           id="video_file" name="video_file" accept="video/*">
                                    @error('video_file')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Formats acceptés: MP4, AVI, MOV, WMV, WebM. Taille max: 10MB</div>
                                </div>

                                <div class="mb-3">
                                    <label for="author" class="form-label">Auteur</label>
                                    <input type="text" class="form-control @error('author') is-invalid @enderror" 
                                           id="author" name="author" value="{{ old('author', $news->author) }}">
                                    @error('author')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="is_published" 
                                               name="is_published" value="1" 
                                               {{ old('is_published', $news->is_published ?? false) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_published">
                                            Publié
                                        </label>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="published_at" class="form-label">Date de publication</label>
                                    <input type="datetime-local" class="form-control @error('published_at') is-invalid @enderror" 
                                           id="published_at" name="published_at" 
                                           value="{{ old('published_at', $news->published_at ? $news->published_at->format('Y-m-d\TH:i') : '') }}">
                                    @error('published_at')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <div class="row">
                                        <div class="col-6">
                                            <small class="text-muted">
                                                <strong>Vues:</strong> {{ $news->views_count }}
                                            </small>
                                        </div>
                                        <div class="col-6">
                                            <small class="text-muted">
                                                <strong>Slug:</strong> {{ $news->slug }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left me-2"></i>Annuler
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>Mettre à jour
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Toggle published_at field based on is_published checkbox
    document.getElementById('is_published').addEventListener('change', function() {
        const publishedAtField = document.getElementById('published_at');
        if (this.checked && !publishedAtField.value) {
            publishedAtField.value = new Date().toISOString().slice(0, 16);
        }
    });
</script>
@endpush
