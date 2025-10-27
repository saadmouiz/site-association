@extends('layouts.app')

@section('title', 'Devenir Partenaire - Association Initiative Al Amal')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-primary-600 to-secondary-600 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-6">Devenir Partenaire</h1>
        <p class="text-xl max-w-3xl mx-auto">
            Rejoignez-nous dans notre mission d'intégration sociale. Ensemble, nous pouvons créer 
            un impact plus fort et durable pour les personnes en situation de vulnérabilité.
        </p>
    </div>
</section>

<!-- Why Partner -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Pourquoi Devenir Partenaire ?</h2>
            <p class="text-lg text-gray-600">Les avantages d'un partenariat avec notre association</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Impact Social -->
            <div class="bg-white p-8 rounded-lg shadow-lg border border-gray-100 text-center">
                <div class="bg-primary-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-heart text-2xl text-primary-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Impact Social Mesurable</h3>
                <p class="text-gray-600">
                    Contribuez concrètement à l'intégration sociale et mesurez l'impact de votre engagement 
                    à travers nos rapports détaillés.
                </p>
            </div>

            <!-- RSE -->
            <div class="bg-white p-8 rounded-lg shadow-lg border border-gray-100 text-center">
                <div class="bg-secondary-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-leaf text-2xl text-secondary-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Valorisation RSE</h3>
                <p class="text-gray-600">
                    Renforcez votre politique de responsabilité sociétale et valorisez votre engagement 
                    auprès de vos parties prenantes.
                </p>
            </div>

            <!-- Visibilité -->
            <div class="bg-white p-8 rounded-lg shadow-lg border border-gray-100 text-center">
                <div class="bg-primary-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-bullhorn text-2xl text-primary-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Visibilité et Communication</h3>
                <p class="text-gray-600">
                    Bénéficiez d'une visibilité sur nos supports de communication et valorisez 
                    votre image de marque responsable.
                </p>
            </div>

            <!-- Réseau -->
            <div class="bg-white p-8 rounded-lg shadow-lg border border-gray-100 text-center">
                <div class="bg-secondary-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-users text-2xl text-secondary-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Réseau Professionnel</h3>
                <p class="text-gray-600">
                    Intégrez un réseau d'entreprises engagées et développez de nouvelles 
                    opportunités de collaboration.
                </p>
            </div>

            <!-- Talents -->
            <div class="bg-white p-8 rounded-lg shadow-lg border border-gray-100 text-center">
                <div class="bg-primary-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-user-tie text-2xl text-primary-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Accès aux Talents</h3>
                <p class="text-gray-600">
                    Rencontrez des candidats motivés et formés par nos programmes d'insertion 
                    professionnelle.
                </p>
            </div>

            <!-- Avantages Fiscaux -->
            <div class="bg-white p-8 rounded-lg shadow-lg border border-gray-100 text-center">
                <div class="bg-secondary-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-calculator text-2xl text-secondary-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Avantages Fiscaux</h3>
                <p class="text-gray-600">
                    Bénéficiez des avantages fiscaux liés au mécénat d'entreprise selon 
                    la législation en vigueur.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Types of Partnership -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Types de Partenariat</h2>
            <p class="text-lg text-gray-600">Différentes formules adaptées à vos besoins et objectifs</p>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Mécénat Financier -->
            <div class="bg-white p-8 rounded-lg shadow-lg">
                <div class="text-center mb-6">
                    <div class="bg-primary-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-donate text-3xl text-primary-600"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900">Mécénat Financier</h3>
                </div>
                
                <ul class="space-y-3 mb-8">
                    <li class="flex items-center text-gray-600">
                        <i class="fas fa-check text-primary-600 mr-3"></i>
                        Soutien financier aux programmes
                    </li>
                    <li class="flex items-center text-gray-600">
                        <i class="fas fa-check text-primary-600 mr-3"></i>
                        Parrainage d'événements
                    </li>
                    <li class="flex items-center text-gray-600">
                        <i class="fas fa-check text-primary-600 mr-3"></i>
                        Financement de projets spécifiques
                    </li>
                    <li class="flex items-center text-gray-600">
                        <i class="fas fa-check text-primary-600 mr-3"></i>
                        Réduction d'impôt jusqu'à 60%
                    </li>
                </ul>
                
                <div class="text-center">
                    <div class="text-lg font-semibold text-gray-900 mb-2">À partir de</div>
                    <div class="text-3xl font-bold text-primary-600 mb-4">1 000€</div>
                    <a href="#contact-form" class="btn-primary w-full">En savoir plus</a>
                </div>
            </div>

            <!-- Mécénat de Compétences -->
            <div class="bg-white p-8 rounded-lg shadow-lg border-2 border-secondary-500">
                <div class="text-center mb-6">
                    <div class="bg-secondary-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-handshake text-3xl text-secondary-600"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900">Mécénat de Compétences</h3>
                    <div class="bg-secondary-500 text-white text-xs px-2 py-1 rounded-full inline-block mt-2">
                        POPULAIRE
                    </div>
                </div>
                
                <ul class="space-y-3 mb-8">
                    <li class="flex items-center text-gray-600">
                        <i class="fas fa-check text-secondary-600 mr-3"></i>
                        Mise à disposition d'expertise
                    </li>
                    <li class="flex items-center text-gray-600">
                        <i class="fas fa-check text-secondary-600 mr-3"></i>
                        Formation de nos bénéficiaires
                    </li>
                    <li class="flex items-center text-gray-600">
                        <i class="fas fa-check text-secondary-600 mr-3"></i>
                        Conseil en gestion/communication
                    </li>
                    <li class="flex items-center text-gray-600">
                        <i class="fas fa-check text-secondary-600 mr-3"></i>
                        Valorisation à la juste valeur
                    </li>
                </ul>
                
                <div class="text-center">
                    <div class="text-lg font-semibold text-gray-900 mb-2">Selon disponibilité</div>
                    <div class="text-3xl font-bold text-secondary-600 mb-4">Sur mesure</div>
                    <a href="#contact-form" class="btn-secondary w-full">Nous contacter</a>
                </div>
            </div>

            <!-- Partenariat Stratégique -->
            <div class="bg-white p-8 rounded-lg shadow-lg">
                <div class="text-center mb-6">
                    <div class="bg-primary-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-rocket text-3xl text-primary-600"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900">Partenariat Stratégique</h3>
                </div>
                
                <ul class="space-y-3 mb-8">
                    <li class="flex items-center text-gray-600">
                        <i class="fas fa-check text-primary-600 mr-3"></i>
                        Co-développement de programmes
                    </li>
                    <li class="flex items-center text-gray-600">
                        <i class="fas fa-check text-primary-600 mr-3"></i>
                        Partenariat long terme
                    </li>
                    <li class="flex items-center text-gray-600">
                        <i class="fas fa-check text-primary-600 mr-3"></i>
                        Gouvernance partagée
                    </li>
                    <li class="flex items-center text-gray-600">
                        <i class="fas fa-check text-primary-600 mr-3"></i>
                        Impact social maximisé
                    </li>
                </ul>
                
                <div class="text-center">
                    <div class="text-lg font-semibold text-gray-900 mb-2">Engagement</div>
                    <div class="text-3xl font-bold text-primary-600 mb-4">3-5 ans</div>
                    <a href="#contact-form" class="bg-gray-600 hover:bg-gray-700 text-white font-medium py-2 px-4 rounded-lg transition-colors w-full inline-block">Discutons-en</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Success Stories -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Témoignages de Partenaires</h2>
            <p class="text-lg text-gray-600">L'expérience de nos partenaires engagés</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="bg-gray-50 p-6 rounded-lg">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-building text-primary-600"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900">TechCorp Solutions</h4>
                        <p class="text-sm text-gray-600">Entreprise de services numériques</p>
                    </div>
                </div>
                <p class="text-gray-700 italic mb-4">
                    "Notre partenariat avec Al Amal nous a permis de former 25 personnes aux métiers du numérique. 
                    Nous avons embauché 8 d'entre elles. Un vrai succès !"
                </p>
                <div class="text-sm text-gray-600">
                    <strong>Partenaire depuis :</strong> 2 ans
                </div>
            </div>

            <div class="bg-gray-50 p-6 rounded-lg">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-secondary-100 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-building text-secondary-600"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900">Banque Solidaire</h4>
                        <p class="text-sm text-gray-600">Institution financière</p>
                    </div>
                </div>
                <p class="text-gray-700 italic mb-4">
                    "Le mécénat de compétences avec Al Amal enrichit nos collaborateurs et renforce 
                    notre engagement sociétal. Une expérience humaine formidable."
                </p>
                <div class="text-sm text-gray-600">
                    <strong>Partenaire depuis :</strong> 3 ans
                </div>
            </div>

            <div class="bg-gray-50 p-6 rounded-lg">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-building text-primary-600"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900">Groupe Industriel ABC</h4>
                        <p class="text-sm text-gray-600">Industrie manufacturière</p>
                    </div>
                </div>
                <p class="text-gray-700 italic mb-4">
                    "Grâce à notre partenariat stratégique, nous avons créé un programme de formation 
                    sur mesure qui répond parfaitement à nos besoins en main-d'œuvre qualifiée."
                </p>
                <div class="text-sm text-gray-600">
                    <strong>Partenaire depuis :</strong> 5 ans
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Partnership Process -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Comment Devenir Partenaire ?</h2>
            <p class="text-lg text-gray-600">Un processus simple et personnalisé</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Step 1 -->
            <div class="text-center">
                <div class="bg-primary-600 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-2xl font-bold text-white">1</span>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Premier Contact</h3>
                <p class="text-gray-600">
                    Contactez-nous pour exprimer votre intérêt et discuter de vos objectifs
                </p>
            </div>
            
            <!-- Step 2 -->
            <div class="text-center">
                <div class="bg-secondary-600 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-2xl font-bold text-white">2</span>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Rencontre Découverte</h3>
                <p class="text-gray-600">
                    Rencontrez notre équipe pour découvrir nos actions et identifier les synergies
                </p>
            </div>
            
            <!-- Step 3 -->
            <div class="text-center">
                <div class="bg-primary-600 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-2xl font-bold text-white">3</span>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Proposition Sur Mesure</h3>
                <p class="text-gray-600">
                    Nous élaborons ensemble une proposition de partenariat adaptée à vos besoins
                </p>
            </div>
            
            <!-- Step 4 -->
            <div class="text-center">
                <div class="bg-secondary-600 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-2xl font-bold text-white">4</span>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Lancement</h3>
                <p class="text-gray-600">
                    Signature de la convention et lancement officiel de notre collaboration
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form -->
<section id="contact-form" class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Contactez-Nous</h2>
            <p class="text-lg text-gray-600">Discutons de votre projet de partenariat</p>
        </div>
        
        <form action="#" method="POST" class="bg-gray-50 p-8 rounded-lg shadow-lg">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Company Information -->
                <div class="md:col-span-2">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informations sur votre organisation</h3>
                </div>
                
                <div>
                    <label for="company_name" class="block text-sm font-medium text-gray-700 mb-2">Nom de l'organisation *</label>
                    <input type="text" id="company_name" name="company_name" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                </div>
                
                <div>
                    <label for="company_sector" class="block text-sm font-medium text-gray-700 mb-2">Secteur d'activité *</label>
                    <select id="company_sector" name="company_sector" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        <option value="">Sélectionnez un secteur</option>
                        <option value="technology">Technologies</option>
                        <option value="finance">Finance/Banque</option>
                        <option value="industry">Industrie</option>
                        <option value="services">Services</option>
                        <option value="retail">Commerce/Distribution</option>
                        <option value="healthcare">Santé</option>
                        <option value="education">Éducation</option>
                        <option value="public">Secteur public</option>
                        <option value="other">Autre</option>
                    </select>
                </div>
                
                <div>
                    <label for="company_size" class="block text-sm font-medium text-gray-700 mb-2">Taille de l'organisation</label>
                    <select id="company_size" name="company_size"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        <option value="">Sélectionnez</option>
                        <option value="1-10">1-10 employés</option>
                        <option value="11-50">11-50 employés</option>
                        <option value="51-200">51-200 employés</option>
                        <option value="201-1000">201-1000 employés</option>
                        <option value="1000+">Plus de 1000 employés</option>
                    </select>
                </div>
                
                <div>
                    <label for="website" class="block text-sm font-medium text-gray-700 mb-2">Site web</label>
                    <input type="url" id="website" name="website"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                </div>
                
                <!-- Contact Person -->
                <div class="md:col-span-2">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 mt-6">Personne de contact</h3>
                </div>
                
                <div>
                    <label for="contact_name" class="block text-sm font-medium text-gray-700 mb-2">Nom complet *</label>
                    <input type="text" id="contact_name" name="contact_name" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                </div>
                
                <div>
                    <label for="contact_position" class="block text-sm font-medium text-gray-700 mb-2">Fonction *</label>
                    <input type="text" id="contact_position" name="contact_position" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                </div>
                
                <div>
                    <label for="contact_email" class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                    <input type="email" id="contact_email" name="contact_email" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                </div>
                
                <div>
                    <label for="contact_phone" class="block text-sm font-medium text-gray-700 mb-2">Téléphone</label>
                    <input type="tel" id="contact_phone" name="contact_phone"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                </div>
                
                <!-- Partnership Interest -->
                <div class="md:col-span-2">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 mt-6">Votre intérêt pour le partenariat</h3>
                </div>
                
                <div class="md:col-span-2">
                    <label for="partnership_type" class="block text-sm font-medium text-gray-700 mb-2">Type de partenariat souhaité *</label>
                    <div class="space-y-2">
                        <label class="flex items-center">
                            <input type="checkbox" name="partnership_type[]" value="financial" class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                            <span class="ml-2 text-sm text-gray-700">Mécénat financier</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="partnership_type[]" value="skills" class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                            <span class="ml-2 text-sm text-gray-700">Mécénat de compétences</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="partnership_type[]" value="strategic" class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                            <span class="ml-2 text-sm text-gray-700">Partenariat stratégique</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="partnership_type[]" value="recruitment" class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                            <span class="ml-2 text-sm text-gray-700">Partenariat recrutement</span>
                        </label>
                    </div>
                </div>
                
                <div class="md:col-span-2">
                    <label for="objectives" class="block text-sm font-medium text-gray-700 mb-2">Vos objectifs *</label>
                    <textarea id="objectives" name="objectives" rows="4" required
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                              placeholder="Décrivez vos objectifs en matière de RSE, les compétences que vous souhaitez partager, vos besoins en recrutement, etc."></textarea>
                </div>
                
                <div class="md:col-span-2">
                    <label for="budget_range" class="block text-sm font-medium text-gray-700 mb-2">Budget envisagé (optionnel)</label>
                    <select id="budget_range" name="budget_range"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        <option value="">Sélectionnez une fourchette</option>
                        <option value="1000-5000">1 000€ - 5 000€</option>
                        <option value="5000-15000">5 000€ - 15 000€</option>
                        <option value="15000-50000">15 000€ - 50 000€</option>
                        <option value="50000+">Plus de 50 000€</option>
                        <option value="skills-only">Mécénat de compétences uniquement</option>
                    </select>
                </div>
                
                <div class="md:col-span-2">
                    <div class="flex items-start">
                        <input type="checkbox" id="privacy_partner" name="privacy_partner" required
                               class="mt-1 h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                        <label for="privacy_partner" class="ml-2 text-sm text-gray-700">
                            J'accepte que mes données soient utilisées pour traiter ma demande de partenariat 
                            et être recontacté par l'association. *
                        </label>
                    </div>
                </div>
            </div>
            
            <div class="mt-8 text-center">
                <button type="submit" class="bg-gradient-to-r from-primary-600 to-secondary-600 hover:from-primary-700 hover:to-secondary-700 text-white font-semibold py-3 px-8 rounded-lg transition-all">
                    <i class="fas fa-paper-plane mr-2"></i>
                    Envoyer ma demande
                </button>
            </div>
        </form>
    </div>
</section>

<!-- Contact Information -->
<section class="py-16 bg-primary-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold mb-6">Vous Préférez Nous Appeler ?</h2>
        <p class="text-xl mb-8 max-w-2xl mx-auto">
            Notre équipe partenariats est disponible pour répondre à toutes vos questions 
            et vous accompagner dans votre démarche.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="tel:+212XXXXXXXXX" class="bg-white text-primary-600 hover:bg-gray-100 font-medium py-3 px-8 rounded-lg transition-colors">
                <i class="fas fa-phone mr-2"></i>+212 XXX XXX XXX
            </a>
            <a href="mailto:partenariats@al-amal.org" class="bg-white text-primary-600 hover:bg-gray-100 font-medium py-3 px-8 rounded-lg transition-colors">
                <i class="fas fa-envelope mr-2"></i>partenariats@al-amal.org
            </a>
        </div>
    </div>
</section>
@endsection
