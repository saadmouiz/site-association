@extends('admin.layouts.app')

@section('title', 'Gestion du carousel')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Gestion du carousel</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Carousel</li>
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
                        <h5 class="card-title mb-0">Images du carousel</h5>
                        <a href="{{ route('admin.carousel.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Ajouter une image
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if($carouselImages->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Titre</th>
                                        <th>Description</th>
                                        <th>Ordre</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="sortable">
                                    @foreach($carouselImages as $image)
                                        <tr data-id="{{ $image->id }}">
                                            <td>
                                                <img src="{{ asset('storage/' . $image->image_path) }}" 
                                                     alt="{{ $image->alt_text }}" 
                                                     class="img-thumbnail" 
                                                     style="width: 80px; height: 60px; object-fit: cover;">
                                            </td>
                                            <td>{{ $image->title ?? 'Sans titre' }}</td>
                                            <td>{{ Str::limit($image->description, 50) }}</td>
                                            <td>
                                                <span class="badge bg-secondary">{{ $image->sort_order }}</span>
                                            </td>
                                            <td>
                                                @if($image->is_active)
                                                    <span class="badge bg-success">Actif</span>
                                                @else
                                                    <span class="badge bg-warning">Inactif</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.carousel.edit', $image) }}" 
                                                       class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('admin.carousel.toggle-active', $image) }}" 
                                                          method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" 
                                                                class="btn btn-sm btn-outline-{{ $image->is_active ? 'warning' : 'success' }}"
                                                                title="{{ $image->is_active ? 'Désactiver' : 'Activer' }}">
                                                            <i class="fas fa-{{ $image->is_active ? 'eye-slash' : 'eye' }}"></i>
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('admin.carousel.destroy', $image) }}" 
                                                          method="POST" 
                                                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette image ?')"
                                                          class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">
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

                        <div class="mt-3">
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Vous pouvez réorganiser les images en les glissant-déposant dans le tableau.
                            </small>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-images text-muted" style="font-size: 3rem;"></i>
                            <h5 class="mt-3 text-muted">Aucune image dans le carousel</h5>
                            <p class="text-muted">Commencez par ajouter votre première image.</p>
                            <a href="{{ route('admin.carousel.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Ajouter une image
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
    // Initialize sortable
    const sortable = Sortable.create(document.getElementById('sortable'), {
        animation: 150,
        onEnd: function(evt) {
            const items = Array.from(document.querySelectorAll('#sortable tr'));
            const order = items.map((item, index) => ({
                id: item.dataset.id,
                sort_order: index + 1
            }));

            // Send reorder request
            fetch('{{ route("admin.carousel.reorder") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ order: order })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update sort order badges
                    items.forEach((item, index) => {
                        const badge = item.querySelector('.badge.bg-secondary');
                        if (badge) {
                            badge.textContent = index + 1;
                        }
                    });
                    
                    // Show success message
                    const toast = document.createElement('div');
                    toast.className = 'toast align-items-center text-white bg-success border-0';
                    toast.innerHTML = `
                        <div class="d-flex">
                            <div class="toast-body">Ordre mis à jour avec succès</div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                        </div>
                    `;
                    document.body.appendChild(toast);
                    const bsToast = new bootstrap.Toast(toast);
                    bsToast.show();
                    setTimeout(() => toast.remove(), 3000);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Erreur lors de la mise à jour de l\'ordre');
            });
        }
    });
</script>
@endpush
