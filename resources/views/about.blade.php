@extends('layouts.app')

@section('title', 'À propos - Association Initiative Al Amal')

@section('content')
<!-- Hero Section -->
<section class="hero-about py-20 bg-gradient-to-br from-gray-50 to-gray-100">
    <div class="container">
        <div class="text-center">
            <h1 class="text-5xl font-bold text-gray-800 mb-6">Qui Nous Sommes</h1>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Découvrez l'histoire, les valeurs et la mission de l'Association Initiative Al Amal 
                pour l'Intégration Sociale.
            </p>
        </div>
    </div>
</section>

<!-- Our Story Section -->
<section class="py-20 bg-white">
    <div class="container">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div>
                <h2 class="text-4xl font-bold text-gray-800 mb-6">Notre Histoire</h2>
                <p class="text-lg text-gray-600 mb-6 leading-relaxed">
                    Fondée en 2010, l'Association Initiative Al Amal est née de la volonté de 
                    créer un pont entre les différentes communautés du Maroc et de favoriser 
                    une intégration sociale harmonieuse.
                </p>
                <p class="text-lg text-gray-600 mb-6 leading-relaxed">
                    Depuis plus de 10 ans, nous nous engageons quotidiennement pour briser 
                    les barrières sociales et économiques, en offrant des solutions concrètes 
                    aux défis de l'intégration.
                </p>
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 bg-red-600 rounded-full flex items-center justify-center text-white font-bold text-xl">
                        10+
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-gray-800">Années d'engagement</div>
                        <div class="text-gray-600">Au service de l'intégration sociale</div>
                    </div>
                </div>
            </div>
            <div class="bg-gradient-to-br from-red-50 to-red-100 rounded-2xl p-8">
                <div class="space-y-6">
                    <div class="timeline-item">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-red-600 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0">
                                2010
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-800 mb-2">Fondation de l'association</h3>
                                <p class="text-gray-600">Création avec la mission de promouvoir l'intégration sociale.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-red-600 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0">
                                2015
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-800 mb-2">Expansion des programmes</h3>
                                <p class="text-gray-600">Lancement des programmes de formation professionnelle.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-red-600 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0">
                                2020
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-800 mb-2">Adaptation numérique</h3>
                                <p class="text-gray-600">Mise en place de solutions digitales pour l'accompagnement.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-red-600 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0">
                                2024
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-800 mb-2">Nouveau départ</h3>
                                <p class="text-gray-600">Expansion vers de nouvelles régions et partenariats stratégiques.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Values Section -->
<section class="py-20 bg-gray-50">
    <div class="container">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Nos Valeurs</h2>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                Nos valeurs fondamentales guident chacune de nos actions et définissent 
                notre engagement envers la communauté.
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="value-card bg-white rounded-2xl p-8 text-center shadow-lg hover:shadow-xl transition-all duration-300">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-heart text-red-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-4">Solidarité</h3>
                <p class="text-gray-600">Nous croyons en la force du collectif et de l'entraide mutuelle.</p>
            </div>
            
            <div class="value-card bg-white rounded-2xl p-8 text-center shadow-lg hover:shadow-xl transition-all duration-300">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-balance-scale text-red-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-4">Équité</h3>
                <p class="text-gray-600">Nous défendons l'égalité des chances pour tous, sans discrimination.</p>
            </div>
            
            <div class="value-card bg-white rounded-2xl p-8 text-center shadow-lg hover:shadow-xl transition-all duration-300">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-handshake text-red-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-4">Respect</h3>
                <p class="text-gray-600">Nous respectons la dignité et l'autonomie de chaque personne.</p>
            </div>
            
            <div class="value-card bg-white rounded-2xl p-8 text-center shadow-lg hover:shadow-xl transition-all duration-300">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-lightbulb text-red-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-4">Innovation</h3>
                <p class="text-gray-600">Nous innovons constamment pour améliorer nos services.</p>
            </div>
        </div>
    </div>
</section>

<!-- Our Team Section -->
<section class="py-20 bg-white">
    <div class="container">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Notre Équipe</h2>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                Une équipe passionnée et engagée, composée de professionnels dédiés 
                à la cause de l'intégration sociale.
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="team-member bg-gray-50 rounded-2xl p-8 text-center hover:shadow-lg transition-all duration-300">
                <div class="w-24 h-24 bg-gradient-to-br from-red-600 to-red-700 rounded-full flex items-center justify-center text-white text-2xl font-bold mx-auto mb-6">
                    AB
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Amina Benali</h3>
                <p class="text-red-600 font-semibold mb-4">Directrice Générale</p>
                <p class="text-gray-600 text-sm">
                    Plus de 15 ans d'expérience dans l'accompagnement social et la gestion d'équipes.
                </p>
            </div>
            
            <div class="team-member bg-gray-50 rounded-2xl p-8 text-center hover:shadow-lg transition-all duration-300">
                <div class="w-24 h-24 bg-gradient-to-br from-red-600 to-red-700 rounded-full flex items-center justify-center text-white text-2xl font-bold mx-auto mb-6">
                    MR
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Mohamed Rachid</h3>
                <p class="text-red-600 font-semibold mb-4">Coordinateur Programmes</p>
                <p class="text-gray-600 text-sm">
                    Spécialisé dans la formation professionnelle et l'insertion des jeunes.
                </p>
            </div>
            
            <div class="team-member bg-gray-50 rounded-2xl p-8 text-center hover:shadow-lg transition-all duration-300">
                <div class="w-24 h-24 bg-gradient-to-br from-red-600 to-red-700 rounded-full flex items-center justify-center text-white text-2xl font-bold mx-auto mb-6">
                    FK
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Fatima Khadija</h3>
                <p class="text-red-600 font-semibold mb-4">Psychologue</p>
                <p class="text-gray-600 text-sm">
                    Accompagnement psychologique et soutien aux familles en difficulté.
                </p>
            </div>
            
            <div class="team-member bg-gray-50 rounded-2xl p-8 text-center hover:shadow-lg transition-all duration-300">
                <div class="w-24 h-24 bg-gradient-to-br from-red-600 to-red-700 rounded-full flex items-center justify-center text-white text-2xl font-bold mx-auto mb-6">
                    YT
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Youssef Tazi</h3>
                <p class="text-red-600 font-semibold mb-4">Chargé de Communication</p>
                <p class="text-gray-600 text-sm">
                    Communication digitale et sensibilisation aux enjeux sociaux.
                </p>
            </div>
            
            <div class="team-member bg-gray-50 rounded-2xl p-8 text-center hover:shadow-lg transition-all duration-300">
                <div class="w-24 h-24 bg-gradient-to-br from-red-600 to-red-700 rounded-full flex items-center justify-center text-white text-2xl font-bold mx-auto mb-6">
                    SA
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Sara Alami</h3>
                <p class="text-red-600 font-semibold mb-4">Formatrice</p>
                <p class="text-gray-600 text-sm">
                    Formation aux compétences professionnelles et soft skills.
                </p>
            </div>
            
            <div class="team-member bg-gray-50 rounded-2xl p-8 text-center hover:shadow-lg transition-all duration-300">
                <div class="w-24 h-24 bg-gradient-to-br from-red-600 to-red-700 rounded-full flex items-center justify-center text-white text-2xl font-bold mx-auto mb-6">
                    +5
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Notre Équipe</h3>
                <p class="text-red-600 font-semibold mb-4">Bénévoles Actifs</p>
                <p class="text-gray-600 text-sm">
                    Plus de 15 bénévoles engagés qui nous accompagnent au quotidien.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Mission Statement Section -->
<section class="py-20 bg-red-600 text-white">
    <div class="container">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-4xl font-bold mb-8">Notre Mission</h2>
            <p class="text-xl mb-8 leading-relaxed">
                L'Association Initiative Al Amal s'engage à créer un environnement inclusif 
                où chaque personne, quelle que soit son origine, sa situation sociale ou 
                économique, peut s'épanouir et contribuer positivement à la société.
            </p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12">
                <div class="mission-item">
                    <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-users text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Accompagner</h3>
                    <p class="opacity-90">Les personnes vers une meilleure intégration sociale</p>
                </div>
                <div class="mission-item">
                    <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-graduation-cap text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Former</h3>
                    <p class="opacity-90">Aux compétences nécessaires à l'insertion professionnelle</p>
                </div>
                <div class="mission-item">
                    <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-balance-scale text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Défendre</h3>
                    <p class="opacity-90">Les droits et l'égalité des chances pour tous</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-20 bg-white">
    <div class="container">
        <div class="text-center">
            <h2 class="text-4xl font-bold mb-6 text-gray-800">Rejoignez Notre Cause</h2>
            <p class="text-xl mb-8 max-w-2xl mx-auto text-gray-600">
                Découvrez comment vous pouvez contribuer à notre mission et faire partie 
                du changement que nous souhaitons voir dans la société.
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
/* Timeline animations */
.timeline-item {
    animation: fadeInUp 0.6s ease-out forwards;
    opacity: 0;
}

.timeline-item:nth-child(1) { animation-delay: 0.1s; }
.timeline-item:nth-child(2) { animation-delay: 0.2s; }
.timeline-item:nth-child(3) { animation-delay: 0.3s; }
.timeline-item:nth-child(4) { animation-delay: 0.4s; }

/* Value card animations */
.value-card {
    animation: fadeInUp 0.6s ease-out forwards;
    opacity: 0;
}

.value-card:nth-child(1) { animation-delay: 0.1s; }
.value-card:nth-child(2) { animation-delay: 0.2s; }
.value-card:nth-child(3) { animation-delay: 0.3s; }
.value-card:nth-child(4) { animation-delay: 0.4s; }

/* Team member animations */
.team-member {
    animation: fadeInUp 0.6s ease-out forwards;
    opacity: 0;
}

.team-member:nth-child(1) { animation-delay: 0.1s; }
.team-member:nth-child(2) { animation-delay: 0.2s; }
.team-member:nth-child(3) { animation-delay: 0.3s; }
.team-member:nth-child(4) { animation-delay: 0.4s; }
.team-member:nth-child(5) { animation-delay: 0.5s; }
.team-member:nth-child(6) { animation-delay: 0.6s; }

/* Mission item animations */
.mission-item {
    animation: fadeInUp 0.6s ease-out forwards;
    opacity: 0;
}

.mission-item:nth-child(1) { animation-delay: 0.1s; }
.mission-item:nth-child(2) { animation-delay: 0.2s; }
.mission-item:nth-child(3) { animation-delay: 0.3s; }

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

/* Hover effects */
.value-card:hover {
    transform: translateY(-5px);
}

.team-member:hover {
    transform: translateY(-5px);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .hero-about h1 {
        font-size: 36px;
    }
    
    .mission h2 {
        font-size: 32px;
    }
}
</style>
@endsection