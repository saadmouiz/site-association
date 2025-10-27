@extends('layouts.app')

@section('title', 'Ce que nous faisons - Association Initiative Al Amal')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-primary-600 to-secondary-600 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-6">Ce Que Nous Faisons</h1>
        <p class="text-xl max-w-3xl mx-auto">
            Découvrez nos projets, activités et réalisations concrètes en faveur de l'intégration sociale 
            et du développement communautaire.
        </p>
    </div>
</section>

<!-- Nos Domaines d'Action -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Nos Domaines d'Action</h2>
            <p class="text-lg text-gray-600">Des interventions ciblées pour un impact maximal</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Intégration Professionnelle -->
            <div class="bg-white p-8 rounded-lg shadow-lg border border-gray-100 hover:shadow-xl transition-shadow">
                <div class="bg-primary-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-briefcase text-2xl text-primary-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4 text-center">Intégration Professionnelle</h3>
                <p class="text-gray-600 mb-6 text-center">
                    Accompagnement personnalisé vers l'emploi : formation, orientation, mise en relation avec les employeurs.
                </p>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li class="flex items-center"><i class="fas fa-check text-primary-600 mr-2"></i>Ateliers de recherche d'emploi</li>
                    <li class="flex items-center"><i class="fas fa-check text-primary-600 mr-2"></i>Formations qualifiantes</li>
                    <li class="flex items-center"><i class="fas fa-check text-primary-600 mr-2"></i>Coaching professionnel</li>
                    <li class="flex items-center"><i class="fas fa-check text-primary-600 mr-2"></i>Réseau d'entreprises partenaires</li>
                </ul>
            </div>

            <!-- Éducation et Formation -->
            <div class="bg-white p-8 rounded-lg shadow-lg border border-gray-100 hover:shadow-xl transition-shadow">
                <div class="bg-secondary-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-graduation-cap text-2xl text-secondary-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4 text-center">Éducation et Formation</h3>
                <p class="text-gray-600 mb-6 text-center">
                    Programmes éducatifs adaptés pour favoriser l'apprentissage et le développement des compétences.
                </p>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li class="flex items-center"><i class="fas fa-check text-secondary-600 mr-2"></i>Cours d'alphabétisation</li>
                    <li class="flex items-center"><i class="fas fa-check text-secondary-600 mr-2"></i>Formations en langues</li>
                    <li class="flex items-center"><i class="fas fa-check text-secondary-600 mr-2"></i>Ateliers numériques</li>
                    <li class="flex items-center"><i class="fas fa-check text-secondary-600 mr-2"></i>Soutien scolaire</li>
                </ul>
            </div>

            <!-- Accompagnement Social -->
            <div class="bg-white p-8 rounded-lg shadow-lg border border-gray-100 hover:shadow-xl transition-shadow">
                <div class="bg-primary-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-hands-helping text-2xl text-primary-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4 text-center">Accompagnement Social</h3>
                <p class="text-gray-600 mb-6 text-center">
                    Soutien individualisé pour surmonter les difficultés sociales et administratives.
                </p>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li class="flex items-center"><i class="fas fa-check text-primary-600 mr-2"></i>Aide aux démarches administratives</li>
                    <li class="flex items-center"><i class="fas fa-check text-primary-600 mr-2"></i>Médiation familiale</li>
                    <li class="flex items-center"><i class="fas fa-check text-primary-600 mr-2"></i>Orientation vers les services</li>
                    <li class="flex items-center"><i class="fas fa-check text-primary-600 mr-2"></i>Écoute et conseil</li>
                </ul>
            </div>

            <!-- Santé et Bien-être -->
            <div class="bg-white p-8 rounded-lg shadow-lg border border-gray-100 hover:shadow-xl transition-shadow">
                <div class="bg-secondary-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-heartbeat text-2xl text-secondary-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4 text-center">Santé et Bien-être</h3>
                <p class="text-gray-600 mb-6 text-center">
                    Promotion de la santé physique et mentale à travers diverses activités et programmes.
                </p>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li class="flex items-center"><i class="fas fa-check text-secondary-600 mr-2"></i>Ateliers de prévention santé</li>
                    <li class="flex items-center"><i class="fas fa-check text-secondary-600 mr-2"></i>Activités sportives</li>
                    <li class="flex items-center"><i class="fas fa-check text-secondary-600 mr-2"></i>Groupes de parole</li>
                    <li class="flex items-center"><i class="fas fa-check text-secondary-600 mr-2"></i>Accès aux soins</li>
                </ul>
            </div>

            <!-- Culture et Loisirs -->
            <div class="bg-white p-8 rounded-lg shadow-lg border border-gray-100 hover:shadow-xl transition-shadow">
                <div class="bg-primary-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-palette text-2xl text-primary-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4 text-center">Culture et Loisirs</h3>
                <p class="text-gray-600 mb-6 text-center">
                    Activités culturelles et récréatives pour favoriser l'épanouissement et le lien social.
                </p>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li class="flex items-center"><i class="fas fa-check text-primary-600 mr-2"></i>Ateliers artistiques</li>
                    <li class="flex items-center"><i class="fas fa-check text-primary-600 mr-2"></i>Sorties culturelles</li>
                    <li class="flex items-center"><i class="fas fa-check text-primary-600 mr-2"></i>Événements communautaires</li>
                    <li class="flex items-center"><i class="fas fa-check text-primary-600 mr-2"></i>Espaces de rencontre</li>
                </ul>
            </div>

            <!-- Logement et Hébergement -->
            <div class="bg-white p-8 rounded-lg shadow-lg border border-gray-100 hover:shadow-xl transition-shadow">
                <div class="bg-secondary-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-home text-2xl text-secondary-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4 text-center">Logement et Hébergement</h3>
                <p class="text-gray-600 mb-6 text-center">
                    Aide à l'accès au logement et accompagnement dans les démarches d'hébergement.
                </p>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li class="flex items-center"><i class="fas fa-check text-secondary-600 mr-2"></i>Recherche de logement</li>
                    <li class="flex items-center"><i class="fas fa-check text-secondary-600 mr-2"></i>Médiation locative</li>
                    <li class="flex items-center"><i class="fas fa-check text-secondary-600 mr-2"></i>Hébergement d'urgence</li>
                    <li class="flex items-center"><i class="fas fa-check text-secondary-600 mr-2"></i>Accompagnement budgétaire</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Nos Réalisations -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Nos Réalisations</h2>
            <p class="text-lg text-gray-600">Des résultats concrets qui témoignent de notre engagement</p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center mb-12">
            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="text-4xl font-bold text-primary-600 mb-2">500+</div>
                <div class="text-gray-600 font-medium">Personnes accompagnées</div>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="text-4xl font-bold text-secondary-600 mb-2">250+</div>
                <div class="text-gray-600 font-medium">Emplois trouvés</div>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="text-4xl font-bold text-primary-600 mb-2">150+</div>
                <div class="text-gray-600 font-medium">Formations dispensées</div>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="text-4xl font-bold text-secondary-600 mb-2">75+</div>
                <div class="text-gray-600 font-medium">Logements obtenus</div>
            </div>
        </div>

        <!-- Projets Phares -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <div class="bg-white p-8 rounded-lg shadow-lg">
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Projet "Insertion Pro"</h3>
                <p class="text-gray-600 mb-6">
                    Programme intensif d'accompagnement vers l'emploi combinant formation professionnelle, 
                    coaching individuel et mise en relation directe avec nos entreprises partenaires.
                </p>
                <div class="grid grid-cols-3 gap-4 text-center mb-6">
                    <div>
                        <div class="text-2xl font-bold text-primary-600">85%</div>
                        <div class="text-sm text-gray-600">Taux d'insertion</div>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-primary-600">120</div>
                        <div class="text-sm text-gray-600">Bénéficiaires</div>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-primary-600">24</div>
                        <div class="text-sm text-gray-600">Mois de durée</div>
                    </div>
                </div>
                <a href="#" class="text-primary-600 hover:text-primary-700 font-medium">
                    En savoir plus <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>

            <div class="bg-white p-8 rounded-lg shadow-lg">
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Programme "Éducation+"</h3>
                <p class="text-gray-600 mb-6">
                    Initiative éducative globale proposant alphabétisation, cours de langues et formation 
                    numérique pour favoriser l'autonomie et l'intégration sociale.
                </p>
                <div class="grid grid-cols-3 gap-4 text-center mb-6">
                    <div>
                        <div class="text-2xl font-bold text-secondary-600">200+</div>
                        <div class="text-sm text-gray-600">Apprenants</div>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-secondary-600">15</div>
                        <div class="text-sm text-gray-600">Formateurs</div>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-secondary-600">90%</div>
                        <div class="text-sm text-gray-600">Satisfaction</div>
                    </div>
                </div>
                <a href="#" class="text-secondary-600 hover:text-secondary-700 font-medium">
                    En savoir plus <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Témoignages -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Témoignages</h2>
            <p class="text-lg text-gray-600">La parole à ceux qui ont bénéficié de notre accompagnement</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="bg-gray-50 p-6 rounded-lg">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-user text-primary-600"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900">Sarah M.</h4>
                        <p class="text-sm text-gray-600">Bénéficiaire du programme Insertion Pro</p>
                    </div>
                </div>
                <p class="text-gray-700 italic">
                    "Grâce à l'accompagnement de l'association, j'ai pu retrouver confiance en moi et 
                    décrocher un emploi stable. L'équipe a été présente à chaque étape."
                </p>
                <div class="flex text-yellow-400 mt-3">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
            </div>

            <div class="bg-gray-50 p-6 rounded-lg">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-secondary-100 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-user text-secondary-600"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900">Ahmed K.</h4>
                        <p class="text-sm text-gray-600">Participant aux ateliers d'alphabétisation</p>
                    </div>
                </div>
                <p class="text-gray-700 italic">
                    "Apprendre à lire et écrire à mon âge semblait impossible. Mais avec la patience 
                    des formateurs, j'ai réussi ! Maintenant je peux aider mes enfants."
                </p>
                <div class="flex text-yellow-400 mt-3">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
            </div>

            <div class="bg-gray-50 p-6 rounded-lg">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-user text-primary-600"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900">Fatima L.</h4>
                        <p class="text-sm text-gray-600">Bénéficiaire aide au logement</p>
                    </div>
                </div>
                <p class="text-gray-700 italic">
                    "Sans l'aide de l'association pour trouver un logement et gérer mon budget, 
                    je ne sais pas où j'en serais aujourd'hui. Merci pour votre humanité."
                </p>
                <div class="flex text-yellow-400 mt-3">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-16 bg-gradient-to-r from-primary-600 to-secondary-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold mb-6">Vous Avez Besoin d'Aide ?</h2>
        <p class="text-xl mb-8 max-w-2xl mx-auto">
            Nos équipes sont là pour vous accompagner dans votre parcours d'intégration. 
            N'hésitez pas à nous contacter pour connaître nos services.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('contact') }}" class="bg-white text-primary-600 hover:bg-gray-100 font-medium py-3 px-8 rounded-lg transition-colors">
                <i class="fas fa-phone mr-2"></i>Nous Contacter
            </a>
            <a href="{{ route('support') }}" class="border-2 border-white text-white hover:bg-white hover:text-primary-600 font-medium py-3 px-8 rounded-lg transition-colors">
                <i class="fas fa-info-circle mr-2"></i>Nos Services
            </a>
        </div>
    </div>
</section>
@endsection
