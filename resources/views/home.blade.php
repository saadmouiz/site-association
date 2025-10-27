@extends('layouts.app')

@section('title', 'Accueil - Association Initiative Al Amal')

@section('content')
<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <!-- Hero Text -->
            <div class="hero-text">
                <h1>L'<span class="highlight">intégration</span><br>par les actes<br>et par les droits</h1>
                <p>
                    Depuis 2010, l'Association Initiative Al Amal intervient de manière indépendante 
                    au Maroc pour garantir un accès universel et durable à l'intégration sociale, 
                    à l'éducation et à l'emploi pour tous.
                </p>
                <div class="hero-buttons">
                    <a href="{{ route('donate') }}" class="btn-primary">
                        <i class="fas fa-heart mr-2"></i>Faire un Don
                    </a>
                    <a href="{{ route('about') }}" class="btn-secondary">Découvrir nos Actions</a>
                </div>
            </div>
            
            <!-- Hero Image/Content -->
            <div class="hero-visual">
                <div style="background: linear-gradient(135deg, #e74c3c, #c0392b); height: 400px; border-radius: 20px; display: flex; align-items: center; justify-content: center; color: white; font-size: 24px; font-weight: bold; text-align: center; padding: 40px;">
                    <div>
                        <i class="fas fa-hands-helping" style="font-size: 80px; margin-bottom: 20px;"></i>
                        <p>Ensemble pour l'intégration sociale</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission Section -->
<section class="mission">
    <div class="container">
        <div class="mission-content">
            <h2>Notre Mission</h2>
            <p>
                L'Association Initiative Al Amal œuvre pour l'intégration sociale et le développement 
                communautaire. Nous croyons que chaque personne a le droit de s'épanouir dans une 
                société inclusive et solidaire.
            </p>
            
            <div class="stats">
                <div class="stat-item">
                    <div class="stat-number">500+</div>
                    <div class="stat-label">Personnes accompagnées</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">50+</div>
                    <div class="stat-label">Projets réalisés</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">25+</div>
                    <div class="stat-label">Partenaires</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">10+</div>
                    <div class="stat-label">Années d'engagement</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Actions Section -->
<section class="actions">
    <div class="container">
        <h2>Nos Actions sur le Terrain</h2>
        <p class="actions-subtitle">Nous sommes ici et là-bas pour accompagner, former et plaider</p>
        
        <div class="actions-grid">
            <div class="action-card">
                <div class="action-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <h3>Formation Professionnelle</h3>
                <p>
                    Nous proposons des programmes de formation adaptés aux besoins du marché 
                    de l'emploi pour favoriser l'insertion professionnelle.
                </p>
                <a href="{{ route('activities') }}" class="action-link">
                    En savoir plus <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <div class="action-card">
                <div class="action-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3>Accompagnement Social</h3>
                <p>
                    Notre équipe accompagne les personnes dans leurs démarches administratives 
                    et leur insertion sociale au quotidien.
                </p>
                <a href="{{ route('activities') }}" class="action-link">
                    En savoir plus <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <div class="action-card">
                <div class="action-icon">
                    <i class="fas fa-heart"></i>
                </div>
                <h3>Soutien Psychologique</h3>
                <p>
                    Nous offrons un soutien psychologique aux personnes en difficulté pour 
                    les aider à surmonter les défis de l'intégration.
                </p>
                <a href="{{ route('activities') }}" class="action-link">
                    En savoir plus <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <div class="action-card">
                <div class="action-icon">
                    <i class="fas fa-balance-scale"></i>
                </div>
                <h3>Défense des Droits</h3>
                <p>
                    Nous défendons les droits des personnes vulnérables et luttons contre 
                    les discriminations dans tous les domaines.
                </p>
                <a href="{{ route('activities') }}" class="action-link">
                    En savoir plus <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <div class="action-card">
                <div class="action-icon">
                    <i class="fas fa-home"></i>
                </div>
                <h3>Logement Social</h3>
                <p>
                    Nous facilitons l'accès au logement pour les personnes en situation 
                    de précarité et les aidons dans leurs démarches.
                </p>
                <a href="{{ route('activities') }}" class="action-link">
                    En savoir plus <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <div class="action-card">
                <div class="action-icon">
                    <i class="fas fa-handshake"></i>
                </div>
                <h3>Partenariats</h3>
                <p>
                    Nous développons des partenariats avec les entreprises et institutions 
                    pour créer des opportunités d'emploi et d'intégration.
                </p>
                <a href="{{ route('partner') }}" class="action-link">
                    En savoir plus <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Impact Section -->
<section class="py-20 bg-white">
    <div class="container">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Notre Impact</h2>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                Découvrez comment nos actions transforment concrètement la vie des personnes 
                que nous accompagnons au quotidien.
            </p>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div>
                <div class="space-y-8">
                    <div class="impact-item">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-chart-line text-red-600"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-gray-800 mb-2">85% de réussite</h3>
                                <p class="text-gray-600">Taux d'insertion professionnelle de nos bénéficiaires dans l'année qui suit leur formation.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="impact-item">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-users text-red-600"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-gray-800 mb-2">500+ familles</h3>
                                <p class="text-gray-600">Familles accompagnées vers une meilleure intégration sociale et économique.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="impact-item">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-graduation-cap text-red-600"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-gray-800 mb-2">200+ diplômés</h3>
                                <p class="text-gray-600">Personnes ayant obtenu une certification professionnelle grâce à nos programmes.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="bg-gradient-to-br from-red-50 to-red-100 rounded-2xl p-8">
                <div class="text-center">
                    <h3 class="text-2xl font-bold text-gray-800 mb-6">Témoignage</h3>
                    <blockquote class="text-lg text-gray-700 mb-6 italic">
                        "Grâce à Al Amal, j'ai pu retrouver confiance en moi et intégrer 
                        le monde du travail. L'accompagnement personnalisé m'a permis de 
                        développer mes compétences et de construire mon avenir."
                    </blockquote>
                    <div class="flex items-center justify-center gap-4">
                        <div class="w-12 h-12 bg-red-600 rounded-full flex items-center justify-center text-white font-bold">
                            A
                        </div>
                        <div class="text-left">
                            <div class="font-semibold text-gray-800">Amina Benali</div>
                            <div class="text-gray-600">Ancienne bénéficiaire, aujourd'hui employée</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Partners Section -->
<section class="py-20 bg-gray-50">
    <div class="container">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Nos Partenaires</h2>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                Nous travaillons en collaboration avec des organisations partageant nos valeurs 
                pour maximiser notre impact social.
            </p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-8 items-center">
            <div class="partner-logo">
                <div class="w-24 h-24 bg-white rounded-lg shadow-md flex items-center justify-center mx-auto">
                    <span class="text-gray-600 font-bold">Logo 1</span>
                </div>
            </div>
            <div class="partner-logo">
                <div class="w-24 h-24 bg-white rounded-lg shadow-md flex items-center justify-center mx-auto">
                    <span class="text-gray-600 font-bold">Logo 2</span>
                </div>
            </div>
            <div class="partner-logo">
                <div class="w-24 h-24 bg-white rounded-lg shadow-md flex items-center justify-center mx-auto">
                    <span class="text-gray-600 font-bold">Logo 3</span>
                </div>
            </div>
            <div class="partner-logo">
                <div class="w-24 h-24 bg-white rounded-lg shadow-md flex items-center justify-center mx-auto">
                    <span class="text-gray-600 font-bold">Logo 4</span>
                </div>
            </div>
            <div class="partner-logo">
                <div class="w-24 h-24 bg-white rounded-lg shadow-md flex items-center justify-center mx-auto">
                    <span class="text-gray-600 font-bold">Logo 5</span>
                </div>
            </div>
            <div class="partner-logo">
                <div class="w-24 h-24 bg-white rounded-lg shadow-md flex items-center justify-center mx-auto">
                    <span class="text-gray-600 font-bold">Logo 6</span>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-12">
            <a href="{{ route('partner') }}" class="btn-primary">
                Devenir Partenaire
            </a>
        </div>
    </div>
</section>

<!-- News Section -->
@if(isset($latestNews) && count($latestNews) > 0)
<section class="py-20 bg-white">
    <div class="container">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Nos Actualités</h2>
            <p class="text-lg text-gray-600">Découvrez nos dernières activités et témoignages</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($latestNews as $news)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 border border-gray-100">
                    @if($news->featured_image)
                        <div class="h-48 overflow-hidden">
                            <img src="{{ asset('storage/' . $news->featured_image) }}" 
                                 alt="{{ $news->title }}" 
                                 class="w-full h-full object-cover">
                        </div>
                    @endif
                    <div class="p-6">
                        <div class="text-sm text-red-600 font-semibold mb-2">{{ $news->created_at->format('d M Y') }}</div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">{{ $news->title }}</h3>
                        <p class="text-gray-600 mb-4">{{ Str::limit($news->excerpt ?? strip_tags($news->content), 120) }}</p>
                        <a href="{{ route('news.show', $news->slug) }}" 
                           class="inline-flex items-center text-red-600 font-semibold hover:text-red-700 transition-colors">
                            Lire la suite 
                            <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="text-center mt-12">
            <a href="{{ route('news.index') }}" class="btn-primary">
                Voir toutes les actualités
            </a>
        </div>
    </div>
</section>
@endif

<!-- Newsletter Section -->
<section class="py-20 bg-red-600 text-white">
    <div class="container">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-4xl font-bold mb-6">Restez Informé</h2>
            <p class="text-xl mb-8 opacity-90">
                Abonnez-vous à notre newsletter pour recevoir nos dernières actualités 
                et découvrir comment vous pouvez nous aider à faire la différence.
            </p>
            
            <form class="max-w-md mx-auto flex gap-4">
                <input type="email" 
                       placeholder="Votre adresse email" 
                       class="flex-1 px-6 py-4 rounded-full text-gray-800 focus:outline-none focus:ring-2 focus:ring-white">
                <button type="submit" 
                        class="bg-white text-red-600 font-bold py-4 px-8 rounded-full hover:bg-gray-100 transition-colors">
                    S'inscrire
                </button>
            </form>
            
            <p class="text-sm mt-4 opacity-75">
                Nous respectons votre vie privée. Désinscription possible à tout moment.
            </p>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="py-20 bg-white">
    <div class="container">
        <div class="text-center">
            <h2 class="text-4xl font-bold mb-6 text-gray-800">Rejoignez Notre Mission</h2>
            <p class="text-xl mb-8 max-w-2xl mx-auto text-gray-600">
                Ensemble, nous pouvons faire la différence. Votre soutien nous aide à continuer 
                notre mission d'intégration sociale et de développement communautaire.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('donate') }}" class="btn-primary">
                    <i class="fas fa-heart mr-2"></i>Faire un Don
                </a>
                <a href="{{ route('support') }}" class="btn-secondary">
                    <i class="fas fa-hands-helping mr-2"></i>Devenir Bénévole
                </a>
                <a href="{{ route('partner') }}" class="btn-outline">
                    <i class="fas fa-handshake mr-2"></i>Devenir Partenaire
                </a>
            </div>
        </div>
    </div>
</section>

<style>
/* Additional animations */
.stat-item {
    animation: fadeInUp 0.6s ease-out forwards;
    opacity: 0;
}

.stat-item:nth-child(1) { animation-delay: 0.1s; }
.stat-item:nth-child(2) { animation-delay: 0.2s; }
.stat-item:nth-child(3) { animation-delay: 0.3s; }
.stat-item:nth-child(4) { animation-delay: 0.4s; }

.action-card {
    animation: fadeInUp 0.6s ease-out forwards;
    opacity: 0;
}

.action-card:nth-child(1) { animation-delay: 0.1s; }
.action-card:nth-child(2) { animation-delay: 0.2s; }
.action-card:nth-child(3) { animation-delay: 0.3s; }
.action-card:nth-child(4) { animation-delay: 0.4s; }
.action-card:nth-child(5) { animation-delay: 0.5s; }
.action-card:nth-child(6) { animation-delay: 0.6s; }

.impact-item {
    animation: fadeInUp 0.6s ease-out forwards;
    opacity: 0;
}

.impact-item:nth-child(1) { animation-delay: 0.1s; }
.impact-item:nth-child(2) { animation-delay: 0.2s; }
.impact-item:nth-child(3) { animation-delay: 0.3s; }

.partner-logo {
    animation: fadeInUp 0.6s ease-out forwards;
    opacity: 0;
}

.partner-logo:nth-child(1) { animation-delay: 0.1s; }
.partner-logo:nth-child(2) { animation-delay: 0.2s; }
.partner-logo:nth-child(3) { animation-delay: 0.3s; }
.partner-logo:nth-child(4) { animation-delay: 0.4s; }
.partner-logo:nth-child(5) { animation-delay: 0.5s; }
.partner-logo:nth-child(6) { animation-delay: 0.6s; }

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Hover effects for buttons */
.btn-primary, .btn-secondary, .btn-outline {
    position: relative;
    overflow: hidden;
}

.btn-primary::before, .btn-secondary::before, .btn-outline::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s;
}

.btn-primary:hover::before, .btn-secondary:hover::before, .btn-outline:hover::before {
    left: 100%;
}

/* Partner logo hover effects */
.partner-logo {
    transition: transform 0.3s ease;
}

.partner-logo:hover {
    transform: translateY(-5px);
}

/* Custom scrollbar */
::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-track {
    background: #f1f1f1;
}

::-webkit-scrollbar-thumb {
    background: #e74c3c;
    border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
    background: #c0392b;
}

/* Newsletter form styles */
input[type="email"] {
    transition: all 0.3s ease;
}

input[type="email"]:focus {
    transform: scale(1.02);
    box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.3);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .hero-text h1 {
        font-size: 32px;
    }
    
    .mission h2 {
        font-size: 32px;
    }
    
    .actions h2 {
        font-size: 32px;
    }
    
    .partner-logo {
        margin-bottom: 20px;
    }
}
</style>
@endsection