@extends('layouts.app')

@section('title', 'Actualités - Association Initiative Al Amal')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-primary-600 to-secondary-600 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-6">Nos Actualités</h1>
        <p class="text-xl max-w-3xl mx-auto">
            Restez informés de nos dernières activités, événements et réalisations 
            en faveur de l'intégration sociale.
        </p>
    </div>
</section>

<!-- Search and Filter Section -->
<section class="py-8 bg-white border-b">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row gap-4 items-center justify-between">
            <!-- Search Bar -->
            <div class="flex-1 max-w-md">
                <form action="{{ route('news.index') }}" method="GET" class="relative">
                    <input type="text" 
                           name="search" 
                           value="{{ request('search') }}"
                           placeholder="Rechercher une actualité..."
                           class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                    <button type="submit" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                        <span class="sr-only">Rechercher</span>
                    </button>
                </form>
            </div>

            <!-- Filter Dropdown -->
            <div class="flex items-center space-x-4">
                <select name="sort" 
                        onchange="window.location.href='{{ route('news.index') }}?sort=' + this.value + '{{ request('search') ? '&search=' . request('search') : '' }}'"
                        class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    <option value="latest" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>Plus récentes</option>
                    <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Plus anciennes</option>
                    <option value="title" {{ request('sort') === 'title' ? 'selected' : '' }}>Titre A-Z</option>
                </select>
            </div>
        </div>
    </div>
</section>

<!-- News Grid -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(isset($news) && count($news) > 0)
            <!-- Results Info -->
            <div class="mb-8">
                <p class="text-gray-600">
                    @if(request('search'))
                        Résultats pour "<strong>{{ request('search') }}</strong>" : 
                    @endif
                    {{ $news->total() }} actualité(s) trouvée(s)
                </p>
            </div>

            <!-- News Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                @foreach($news as $article)
                    <article class="card card-hover bg-white">
                        <div class="relative">
                            @if($article->featured_image)
                                <img src="{{ asset('storage/' . $article->featured_image) }}" 
                                     alt="{{ $article->title }}" 
                                     class="w-full h-48 object-cover">
                            @else
                                <div class="w-full h-48 bg-gradient-to-br from-primary-100 to-secondary-100 flex items-center justify-center">
                                    <i class="fas fa-newspaper text-4xl text-primary-400"></i>
                                </div>
                            @endif
                            
                            <!-- Date Badge -->
                            <div class="absolute top-4 left-4">
                                <span class="bg-primary-600 text-white px-3 py-1 rounded-full text-sm font-medium">
                                    {{ $article->created_at->format('d M Y') }}
                                </span>
                            </div>

                            <!-- Reading Time -->
                            <div class="absolute top-4 right-4">
                                <span class="bg-black bg-opacity-50 text-white px-2 py-1 rounded text-xs">
                                    {{ ceil(str_word_count(strip_tags($article->content)) / 200) }} min
                                </span>
                            </div>
                        </div>
                        
                        <div class="p-6">
                            <h3 class="text-xl font-semibold text-gray-900 mb-3 line-clamp-2">
                                {{ $article->title }}
                            </h3>
                            
                            <p class="text-gray-600 mb-4 line-clamp-3">
                                {{ Str::limit($article->excerpt ?? strip_tags($article->content), 150) }}
                            </p>
                            
                            <!-- Meta Info -->
                            <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                                <span class="flex items-center">
                                    <i class="fas fa-user mr-1"></i>
                                    {{ $article->author ?? 'Admin' }}
                                </span>
                                @if($article->views_count)
                                    <span class="flex items-center">
                                        <i class="fas fa-eye mr-1"></i>
                                        {{ $article->views_count }} vues
                                    </span>
                                @endif
                            </div>
                            
                            <a href="{{ route('news.show', $article->slug) }}" 
                               class="inline-flex items-center text-primary-600 hover:text-primary-700 font-medium transition-colors">
                                Lire la suite 
                                <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="flex justify-center">
                {{ $news->appends(request()->query())->links('pagination::tailwind') }}
            </div>

        @else
            <!-- Empty State -->
            <div class="text-center py-16">
                <i class="fas fa-newspaper text-6xl text-gray-300 mb-6"></i>
                <h3 class="text-2xl font-semibold text-gray-500 mb-4">
                    @if(request('search'))
                        Aucun résultat trouvé
                    @else
                        Aucune actualité disponible
                    @endif
                </h3>
                <p class="text-gray-400 mb-8">
                    @if(request('search'))
                        Essayez avec d'autres mots-clés ou <a href="{{ route('news.index') }}" class="text-primary-600 hover:text-primary-700">voir toutes les actualités</a>.
                    @else
                        Les actualités seront publiées prochainement.
                    @endif
                </p>
                
                @if(!request('search'))
                    <a href="{{ route('home') }}" class="btn-primary">
                        <i class="fas fa-home mr-2"></i>Retour à l'accueil
                    </a>
                @endif
            </div>
        @endif
    </div>
</section>

<!-- Newsletter Subscription -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="max-w-2xl mx-auto">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Restez Informés</h2>
            <p class="text-lg text-gray-600 mb-8">
                Abonnez-vous à notre newsletter pour recevoir nos dernières actualités 
                directement dans votre boîte mail.
            </p>
            
            <form action="#" method="POST" class="flex flex-col sm:flex-row gap-4 max-w-md mx-auto">
                @csrf
                <input type="email" 
                       name="email" 
                       placeholder="Votre adresse email"
                       required
                       class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                <button type="submit" class="btn-primary whitespace-nowrap">
                    <i class="fas fa-envelope mr-2"></i>S'abonner
                </button>
            </form>
            
            <p class="text-sm text-gray-500 mt-4">
                Nous respectons votre vie privée. Pas de spam, désabonnement facile.
            </p>
        </div>
    </div>
</section>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection
