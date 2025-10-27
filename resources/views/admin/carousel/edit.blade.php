@extends('admin.layouts.app')

@section('title', 'Modifier l\'image du carousel')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Modifier l'image du carousel</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.carousel.index') }}">Carousel</a></li>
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
                    <h5 class="card-title mb-0">Modifier l'image</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.carousel.update', $carouselImage) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-8">
                                @if($carouselImage->image_path)
                                    <div class="mb-4">
                                        <label class="form-label">Image actuelle</label>
                                        <div class="text-center">
                                            <img src="{{ asset('storage/' . $carouselImage->image_path) }}" 
                                                 alt="{{ $carouselImage->alt_text }}" 
                                                 class="img-fluid rounded" 
                                                 style="max-height: 300px;">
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
                                    <label for="image_path" class="form-label">
                                        {{ $carouselImage->image_path ? 'Nouvelle image' : 'Image' }}
                                    </label>
                                    <input type="file" class="form-control @error('image_path') is-invalid @enderror" 
                                           id="image_path" name="image_path" accept="image/*">
                                    @error('image_path')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Formats acceptés: JPG, PNG, GIF, WebP. Taille max: 5MB</div>
                                </div>

                                <div class="mb-3">
                                    <label for="title" class="form-label">Titre</label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                           id="title" name="title" value="{{ old('title', $carouselImage->title) }}" 
                                           placeholder="Titre de l'image (optionnel)">
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" name="description" rows="4" 
                                              placeholder="Description de l'image (optionnel)">{{ old('description', $carouselImage->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="alt_text" class="form-label">Texte alternatif</label>
                                    <input type="text" class="form-control @error('alt_text') is-invalid @enderror" 
                                           id="alt_text" name="alt_text" value="{{ old('alt_text', $carouselImage->alt_text) }}" 
                                           placeholder="Texte alternatif pour l'accessibilité">
                                    @error('alt_text')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Important pour l'accessibilité et le SEO</div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="sort_order" class="form-label">Ordre d'affichage</label>
                                    <input type="number" class="form-control @error('sort_order') is-invalid @enderror" 
                                           id="sort_order" name="sort_order" value="{{ old('sort_order', $carouselImage->sort_order) }}" 
                                           min="1" step="1">
                                    @error('sort_order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Les images sont triées par ordre croissant</div>
                                </div>

                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="is_active" 
                                               name="is_active" value="1" 
                                               {{ old('is_active', $carouselImage->is_active) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">
                                            Activer l'image
                                        </label>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="card bg-light">
                                        <div class="card-body">
                                            <h6 class="card-title">Aperçu</h6>
                                            <div id="image-preview" class="text-center">
                                                @if($carouselImage->image_path)
                                                    <img src="{{ asset('storage/' . $carouselImage->image_path) }}" 
                                                         alt="{{ $carouselImage->alt_text }}" 
                                                         class="img-fluid rounded" 
                                                         style="max-height: 200px;">
                                                @else
                                                    <p class="text-muted">Aucune image</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="card">
                                        <div class="card-body">
                                            <h6 class="card-title">Informations</h6>
                                            <small class="text-muted">
                                                <strong>Créée le:</strong><br>
                                                {{ $carouselImage->created_at->format('d/m/Y à H:i') }}
                                            </small><br><br>
                                            <small class="text-muted">
                                                <strong>Modifiée le:</strong><br>
                                                {{ $carouselImage->updated_at->format('d/m/Y à H:i') }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('admin.carousel.index') }}" class="btn btn-secondary">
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
    // Image preview
    document.getElementById('image_path').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const preview = document.getElementById('image-preview');
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = `
                    <img src="${e.target.result}" 
                         alt="Aperçu" 
                         class="img-fluid rounded" 
                         style="max-height: 200px;">
                `;
            };
            reader.readAsDataURL(file);
        }
    });

    // Auto-generate alt text from title
    document.getElementById('title').addEventListener('input', function() {
        const title = this.value;
        const altText = document.getElementById('alt_text');
        
        if (title && !altText.value) {
            altText.value = title;
        }
    });
</script>
@endpush
