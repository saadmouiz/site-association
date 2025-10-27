@extends('layouts.app')

@section('title', 'Nous Soutenir - Association Initiative Al Amal')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-primary-600 to-secondary-600 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-6">Nous Soutenir</h1>
        <p class="text-xl max-w-3xl mx-auto">
            Votre soutien est essentiel pour poursuivre notre mission d'intégration sociale. 
            Découvrez les différentes façons de nous aider.
        </p>
    </div>
</section>

<!-- Moyens de Soutien -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Comment Nous Aider ?</h2>
            <p class="text-lg text-gray-600">Plusieurs façons de contribuer à notre cause</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Don Financier -->
            <div class="bg-white p-8 rounded-lg shadow-lg border border-gray-100 hover:shadow-xl transition-shadow text-center">
                <div class="bg-primary-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-heart text-3xl text-primary-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Don Financier</h3>
                <p class="text-gray-600 mb-6">
                    Votre contribution financière nous permet de financer nos programmes et d'accompagner 
                    plus de personnes dans leur parcours d'intégration.
                </p>
                <a href="{{ route('donate') }}" class="btn-primary w-full">
                    <i class="fas fa-donate mr-2"></i>Faire un don
                </a>
            </div>

            <!-- Bénévolat -->
            <div class="bg-white p-8 rounded-lg shadow-lg border border-gray-100 hover:shadow-xl transition-shadow text-center">
                <div class="bg-secondary-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-hands-helping text-3xl text-secondary-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Bénévolat</h3>
                <p class="text-gray-600 mb-6">
                    Donnez de votre temps et de vos compétences pour accompagner directement nos bénéficiaires 
                    et enrichir nos programmes.
                </p>
                <a href="#volunteer-form" class="btn-secondary w-full">
                    <i class="fas fa-user-plus mr-2"></i>Devenir bénévole
                </a>
            </div>

            <!-- Don en Nature -->
            <div class="bg-white p-8 rounded-lg shadow-lg border border-gray-100 hover:shadow-xl transition-shadow text-center">
                <div class="bg-primary-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-box text-3xl text-primary-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Don en Nature</h3>
                <p class="text-gray-600 mb-6">
                    Matériel informatique, vêtements, mobilier... Vos dons matériels sont précieux 
                    pour équiper nos locaux et aider nos bénéficiaires.
                </p>
                <a href="#contact-donation" class="bg-gray-600 hover:bg-gray-700 text-white font-medium py-2 px-4 rounded-lg transition-colors w-full inline-block">
                    <i class="fas fa-phone mr-2"></i>Nous contacter
                </a>
            </div>

            <!-- Parrainage -->
            <div class="bg-white p-8 rounded-lg shadow-lg border border-gray-100 hover:shadow-xl transition-shadow text-center">
                <div class="bg-secondary-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-user-friends text-3xl text-secondary-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Parrainage</h3>
                <p class="text-gray-600 mb-6">
                    Accompagnez personnellement une personne dans son parcours d'intégration 
                    en devenant son parrain ou sa marraine.
                </p>
                <a href="#sponsorship-info" class="bg-orange-600 hover:bg-orange-700 text-white font-medium py-2 px-4 rounded-lg transition-colors w-full inline-block">
                    <i class="fas fa-handshake mr-2"></i>En savoir plus
                </a>
            </div>

            <!-- Sensibilisation -->
            <div class="bg-white p-8 rounded-lg shadow-lg border border-gray-100 hover:shadow-xl transition-shadow text-center">
                <div class="bg-primary-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-bullhorn text-3xl text-primary-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Sensibilisation</h3>
                <p class="text-gray-600 mb-6">
                    Partagez notre cause autour de vous, sur les réseaux sociaux, et aidez-nous 
                    à faire connaître notre mission.
                </p>
                <a href="#share-mission" class="bg-purple-600 hover:bg-purple-700 text-white font-medium py-2 px-4 rounded-lg transition-colors w-full inline-block">
                    <i class="fas fa-share mr-2"></i>Partager
                </a>
            </div>

            <!-- Mécénat d'Entreprise -->
            <div class="bg-white p-8 rounded-lg shadow-lg border border-gray-100 hover:shadow-xl transition-shadow text-center">
                <div class="bg-secondary-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-building text-3xl text-secondary-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Mécénat d'Entreprise</h3>
                <p class="text-gray-600 mb-6">
                    Votre entreprise souhaite s'engager ? Découvrez nos solutions de partenariat 
                    et de mécénat adaptées aux entreprises.
                </p>
                <a href="{{ route('partner') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-lg transition-colors w-full inline-block">
                    <i class="fas fa-briefcase mr-2"></i>Partenariat
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Impact de Votre Soutien -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">L'Impact de Votre Soutien</h2>
            <p class="text-lg text-gray-600">Voici ce que permettent vos dons</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="bg-white p-6 rounded-lg shadow-md text-center">
                <div class="text-4xl font-bold text-primary-600 mb-2">20€</div>
                <div class="text-gray-700 font-medium mb-2">Un kit de formation</div>
                <div class="text-sm text-gray-600">Fournitures scolaires pour un apprenant en alphabétisation</div>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow-md text-center">
                <div class="text-4xl font-bold text-secondary-600 mb-2">50€</div>
                <div class="text-gray-700 font-medium mb-2">3 heures d'accompagnement</div>
                <div class="text-sm text-gray-600">Suivi personnalisé par un travailleur social</div>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow-md text-center">
                <div class="text-4xl font-bold text-primary-600 mb-2">100€</div>
                <div class="text-gray-700 font-medium mb-2">Une formation complète</div>
                <div class="text-sm text-gray-600">Module de formation professionnelle pour un bénéficiaire</div>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow-md text-center">
                <div class="text-4xl font-bold text-secondary-600 mb-2">200€</div>
                <div class="text-gray-700 font-medium mb-2">Un mois d'accompagnement</div>
                <div class="text-sm text-gray-600">Suivi global d'une famille en difficulté</div>
            </div>
        </div>
    </div>
</section>

<!-- Formulaire Bénévolat -->
<section id="volunteer-form" class="py-16 bg-white">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Devenir Bénévole</h2>
            <p class="text-lg text-gray-600">Rejoignez notre équipe de bénévoles engagés</p>
        </div>
        
        <form action="#" method="POST" class="bg-gray-50 p-8 rounded-lg shadow-md">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="first_name" class="block text-sm font-medium text-gray-700 mb-2">Prénom *</label>
                    <input type="text" id="first_name" name="first_name" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                </div>
                
                <div>
                    <label for="last_name" class="block text-sm font-medium text-gray-700 mb-2">Nom *</label>
                    <input type="text" id="last_name" name="last_name" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                </div>
                
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                    <input type="email" id="email" name="email" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                </div>
                
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Téléphone</label>
                    <input type="tel" id="phone" name="phone"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                </div>
                
                <div class="md:col-span-2">
                    <label for="skills" class="block text-sm font-medium text-gray-700 mb-2">Compétences et expériences</label>
                    <textarea id="skills" name="skills" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                              placeholder="Décrivez vos compétences, expériences professionnelles ou bénévoles..."></textarea>
                </div>
                
                <div class="md:col-span-2">
                    <label for="availability" class="block text-sm font-medium text-gray-700 mb-2">Disponibilité</label>
                    <textarea id="availability" name="availability" rows="2"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                              placeholder="Indiquez vos créneaux de disponibilité (jours, heures...)"></textarea>
                </div>
                
                <div class="md:col-span-2">
                    <label for="motivation" class="block text-sm font-medium text-gray-700 mb-2">Motivation *</label>
                    <textarea id="motivation" name="motivation" rows="4" required
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                              placeholder="Pourquoi souhaitez-vous devenir bénévole dans notre association ?"></textarea>
                </div>
                
                <div class="md:col-span-2">
                    <div class="flex items-start">
                        <input type="checkbox" id="terms" name="terms" required
                               class="mt-1 h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                        <label for="terms" class="ml-2 text-sm text-gray-700">
                            J'accepte d'être contacté(e) par l'association et je consens au traitement de mes données personnelles 
                            dans le cadre de ma candidature bénévole. *
                        </label>
                    </div>
                </div>
            </div>
            
            <div class="mt-8 text-center">
                <button type="submit" class="btn-primary px-8 py-3">
                    <i class="fas fa-paper-plane mr-2"></i>Envoyer ma candidature
                </button>
            </div>
        </form>
    </div>
</section>

<!-- Témoignages de Bénévoles -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Témoignages de Bénévoles</h2>
            <p class="text-lg text-gray-600">L'expérience de nos bénévoles</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-user text-primary-600"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900">Marie D.</h4>
                        <p class="text-sm text-gray-600">Bénévole depuis 3 ans</p>
                    </div>
                </div>
                <p class="text-gray-700 italic">
                    "Être bénévole ici m'apporte énormément. Chaque sourire, chaque progrès des personnes 
                    que j'accompagne me donne une immense satisfaction."
                </p>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-secondary-100 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-user text-secondary-600"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900">Jean-Pierre L.</h4>
                        <p class="text-sm text-gray-600">Formateur bénévole</p>
                    </div>
                </div>
                <p class="text-gray-700 italic">
                    "Transmettre mes compétences professionnelles à des personnes motivées est 
                    une expérience enrichissante qui donne du sens à ma retraite."
                </p>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-user text-primary-600"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900">Sophia K.</h4>
                        <p class="text-sm text-gray-600">Accompagnatrice administrative</p>
                    </div>
                </div>
                <p class="text-gray-700 italic">
                    "Aider les gens dans leurs démarches administratives me permet de me sentir utile 
                    et de créer du lien social dans ma ville."
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Contact pour Dons -->
<section id="contact-donation" class="py-16 bg-primary-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold mb-6">Une Question sur les Dons ?</h2>
        <p class="text-xl mb-8 max-w-2xl mx-auto">
            Notre équipe est à votre disposition pour répondre à toutes vos questions 
            concernant les différentes façons de nous soutenir.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="tel:+212XXXXXXXXX" class="bg-white text-primary-600 hover:bg-gray-100 font-medium py-3 px-8 rounded-lg transition-colors">
                <i class="fas fa-phone mr-2"></i>+212 XXX XXX XXX
            </a>
            <a href="mailto:dons@al-amal.org" class="bg-white text-primary-600 hover:bg-gray-100 font-medium py-3 px-8 rounded-lg transition-colors">
                <i class="fas fa-envelope mr-2"></i>dons@al-amal.org
            </a>
        </div>
    </div>
</section>
@endsection
