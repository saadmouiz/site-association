@extends('layouts.app')

@section('title', $news->title . ' - Association Initiative Al Amal')

@section('content')
<!-- Article Header -->
<article class="bg-white">
    <!-- Featured Image -->
    @if($news->featured_image)
        <div class="relative h-64 md:h-96 overflow-hidden">
            <img src="{{ asset('storage/' . $news->featured_image) }}" 
                 alt="{{ $news->title }}" 
                 class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-black bg-opacity-30"></div>
        </div>
    @endif

    <!-- Article Content -->
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Breadcrumb -->
        <nav class="mb-8" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-2 text-sm">
                <li><a href="{{ route('home') }}" class="text-gray-500 hover:text-primary-600">Accueil</a></li>
                <li><i class="fas fa-chevron-right text-gray-400 text-xs"></i></li>
                <li><a href="{{ route('news.index') }}" class="text-gray-500 hover:text-primary-600">Actualités</a></li>
                <li><i class="fas fa-chevron-right text-gray-400 text-xs"></i></li>
                <li class="text-gray-900 font-medium">{{ Str::limit($news->title, 50) }}</li>
            </ol>
        </nav>

        <!-- Article Meta -->
        <div class="mb-8">
            <div class="flex flex-wrap items-center gap-4 text-sm text-gray-600 mb-4">
                <span class="flex items-center">
                    <i class="fas fa-calendar mr-2"></i>
                    {{ $news->created_at->format('d F Y') }}
                </span>
                <span class="flex items-center">
                    <i class="fas fa-user mr-2"></i>
                    {{ $news->author ?? 'Administration' }}
                </span>
                <span class="flex items-center">
                    <i class="fas fa-clock mr-2"></i>
                    {{ ceil(str_word_count(strip_tags($news->content)) / 200) }} min de lecture
                </span>
                @if($news->views_count)
                    <span class="flex items-center">
                        <i class="fas fa-eye mr-2"></i>
                        {{ $news->views_count }} vues
                    </span>
                @endif
            </div>
        </div>

        <!-- Article Title -->
        <header class="mb-8">
            <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 leading-tight mb-4">
                {{ $news->title }}
            </h1>
            
            @if($news->excerpt)
                <p class="text-xl text-gray-600 leading-relaxed">
                    {{ $news->excerpt }}
                </p>
            @endif
        </header>

        <!-- Social Sharing -->
        <div class="mb-8 pb-8 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-700">Partager cet article :</span>
                <div class="flex items-center space-x-3">
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}" 
                       target="_blank"
                       class="flex items-center justify-center w-10 h-10 bg-blue-600 text-white rounded-full hover:bg-blue-700 transition-colors">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->fullUrl()) }}&text={{ urlencode($news->title) }}" 
                       target="_blank"
                       class="flex items-center justify-center w-10 h-10 bg-sky-400 text-white rounded-full hover:bg-sky-500 transition-colors">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->fullUrl()) }}" 
                       target="_blank"
                       class="flex items-center justify-center w-10 h-10 bg-blue-700 text-white rounded-full hover:bg-blue-800 transition-colors">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <button onclick="copyToClipboard('{{ request()->fullUrl() }}')" 
                            class="flex items-center justify-center w-10 h-10 bg-gray-600 text-white rounded-full hover:bg-gray-700 transition-colors">
                        <i class="fas fa-link"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Article Content -->
        <div class="prose prose-lg max-w-none">
            {!! $news->content !!}
        </div>

        <!-- Image Gallery -->
        @if($news->images && count($news->images) > 0)
            <div class="mt-12">
                <h3 class="text-2xl font-bold text-gray-900 mb-6">Galerie Photos</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($news->images as $image)
                        <div class="relative group cursor-pointer" onclick="openLightbox('{{ asset('storage/' . $image->image_path) }}', '{{ $image->alt_text ?? '' }}')">
                            <img src="{{ asset('storage/' . $image->image_path) }}" 
                                 alt="{{ $image->alt_text ?? 'Image de l\'article' }}" 
                                 class="w-full h-48 object-cover rounded-lg">
                            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 transition-all rounded-lg flex items-center justify-center">
                                <i class="fas fa-search-plus text-white opacity-0 group-hover:opacity-100 text-2xl transition-all"></i>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Videos -->
        @if($news->videos && count($news->videos) > 0)
            <div class="mt-12">
                <h3 class="text-2xl font-bold text-gray-900 mb-6">Vidéos</h3>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    @foreach($news->videos as $video)
                        <div class="relative">
                            @if(Str::contains($video->video_url, 'youtube.com') || Str::contains($video->video_url, 'youtu.be'))
                                <div class="aspect-w-16 aspect-h-9">
                                    <iframe src="{{ $video->video_url }}" 
                                            frameborder="0" 
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                            allowfullscreen
                                            class="w-full h-64 rounded-lg"></iframe>
                                </div>
                            @else
                                <video controls class="w-full h-64 rounded-lg">
                                    <source src="{{ asset('storage/' . $video->video_path) }}" type="video/mp4">
                                    Votre navigateur ne supporte pas la lecture vidéo.
                                </video>
                            @endif
                            @if($video->title)
                                <p class="text-sm text-gray-600 mt-2">{{ $video->title }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Tags -->
        @if($news->tags && count($news->tags) > 0)
            <div class="mt-12 pt-8 border-t border-gray-200">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-sm font-medium text-gray-700">Tags :</span>
                    @foreach($news->tags as $tag)
                        <span class="bg-primary-100 text-primary-800 px-3 py-1 rounded-full text-sm">
                            #{{ $tag->name }}
                        </span>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</article>

<!-- Related Articles -->
@if(isset($relatedNews) && count($relatedNews) > 0)
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Articles Similaires</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($relatedNews as $related)
                    <article class="card card-hover bg-white">
                        <div class="relative">
                            @if($related->featured_image)
                                <img src="{{ asset('storage/' . $related->featured_image) }}" 
                                     alt="{{ $related->title }}" 
                                     class="w-full h-48 object-cover">
                            @else
                                <div class="w-full h-48 bg-gradient-to-br from-primary-100 to-secondary-100 flex items-center justify-center">
                                    <i class="fas fa-newspaper text-4xl text-primary-400"></i>
                                </div>
                            @endif
                            <div class="absolute top-4 left-4">
                                <span class="bg-primary-600 text-white px-3 py-1 rounded-full text-sm font-medium">
                                    {{ $related->created_at->format('d M Y') }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-3 line-clamp-2">
                                {{ $related->title }}
                            </h3>
                            <p class="text-gray-600 mb-4 line-clamp-2">
                                {{ Str::limit($related->excerpt ?? strip_tags($related->content), 100) }}
                            </p>
                            <a href="{{ route('news.show', $related->slug) }}" 
                               class="inline-flex items-center text-primary-600 hover:text-primary-700 font-medium transition-colors">
                                Lire l'article 
                                <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif

<!-- Back to News -->
<section class="py-8 bg-white border-t">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <a href="{{ route('news.index') }}" 
               class="inline-flex items-center text-primary-600 hover:text-primary-700 font-medium transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
                Retour aux actualités
            </a>
        </div>
    </div>
</section>

<!-- Lightbox Modal -->
<div id="lightbox" class="fixed inset-0 bg-black bg-opacity-75 z-50 hidden flex items-center justify-center p-4">
    <div class="relative max-w-4xl max-h-full">
        <img id="lightbox-image" src="" alt="" class="max-w-full max-h-full object-contain">
        <button onclick="closeLightbox()" 
                class="absolute top-4 right-4 text-white hover:text-gray-300 text-2xl">
            <i class="fas fa-times"></i>
        </button>
    </div>
</div>

<script>
// Copy to clipboard function
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        // Show success message
        const button = event.target.closest('button');
        const originalIcon = button.innerHTML;
        button.innerHTML = '<i class="fas fa-check"></i>';
        button.classList.add('bg-green-600');
        
        setTimeout(() => {
            button.innerHTML = originalIcon;
            button.classList.remove('bg-green-600');
        }, 2000);
    });
}

// Lightbox functions
function openLightbox(src, alt) {
    const lightbox = document.getElementById('lightbox');
    const image = document.getElementById('lightbox-image');
    image.src = src;
    image.alt = alt;
    lightbox.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    const lightbox = document.getElementById('lightbox');
    lightbox.classList.add('hidden');
    document.body.style.overflow = 'auto';
}

// Close lightbox on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeLightbox();
    }
});

// Close lightbox on background click
document.getElementById('lightbox').addEventListener('click', function(e) {
    if (e.target === this) {
        closeLightbox();
    }
});
</script>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.prose {
    color: #374151;
    line-height: 1.75;
}

.prose p {
    margin-bottom: 1.25rem;
}

.prose h2, .prose h3, .prose h4 {
    color: #111827;
    font-weight: 600;
    margin-top: 2rem;
    margin-bottom: 1rem;
}

.prose h2 {
    font-size: 1.5rem;
}

.prose h3 {
    font-size: 1.25rem;
}

.prose ul, .prose ol {
    margin: 1.25rem 0;
    padding-left: 1.5rem;
}

.prose li {
    margin: 0.5rem 0;
}

.prose blockquote {
    border-left: 4px solid #3B82F6;
    padding-left: 1rem;
    margin: 1.5rem 0;
    font-style: italic;
    color: #6B7280;
}
</style>
@endsection
