@extends('layouts.app')

@section('title', 'Contact - Association Initiative Al Amal')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-primary-600 to-secondary-600 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-6">Contactez-Nous</h1>
        <p class="text-xl max-w-3xl mx-auto">
            Une question ? Un projet ? Une envie de nous rejoindre ? 
            Notre équipe est à votre écoute pour vous accompagner.
        </p>
    </div>
</section>

<!-- Contact Information -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Contact Form -->
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Envoyez-nous un Message</h2>
                <form action="#" method="POST" class="space-y-6">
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
                    
                    <div>
                        <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">Sujet *</label>
                        <select id="subject" name="subject" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            <option value="">Sélectionnez un sujet</option>
                            <option value="information">Demande d'information</option>
                            <option value="volunteer">Bénévolat</option>
                            <option value="partnership">Partenariat</option>
                            <option value="donation">Don et soutien</option>
                            <option value="beneficiary">Devenir bénéficiaire</option>
                            <option value="press">Presse et médias</option>
                            <option value="other">Autre</option>
                        </select>
                    </div>
                    
                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Message *</label>
                        <textarea id="message" name="message" rows="6" required
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                                  placeholder="Décrivez votre demande ou votre message..."></textarea>
                    </div>
                    
                    <div>
                        <div class="flex items-start">
                            <input type="checkbox" id="privacy" name="privacy" required
                                   class="mt-1 h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                            <label for="privacy" class="ml-2 text-sm text-gray-700">
                                J'accepte que mes données personnelles soient utilisées pour traiter ma demande 
                                et me recontacter si nécessaire. *
                            </label>
                        </div>
                    </div>
                    
                    <div>
                        <button type="submit" class="btn-primary w-full">
                            <i class="fas fa-paper-plane mr-2"></i>
                            Envoyer le message
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Contact Information -->
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Nos Coordonnées</h2>
                
                <div class="space-y-8">
                    <!-- Address -->
                    <div class="flex items-start">
                        <div class="bg-primary-100 w-12 h-12 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                            <i class="fas fa-map-marker-alt text-primary-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Adresse</h3>
                            <p class="text-gray-600">
                                [Adresse à définir]<br>
                                [Code Postal] [Ville]<br>
                                Maroc
                            </p>
                        </div>
                    </div>
                    
                    <!-- Phone -->
                    <div class="flex items-start">
                        <div class="bg-secondary-100 w-12 h-12 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                            <i class="fas fa-phone text-secondary-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Téléphone</h3>
                            <p class="text-gray-600">
                                <a href="tel:+212XXXXXXXXX" class="hover:text-primary-600 transition-colors">
                                    +212 XXX XXX XXX
                                </a>
                            </p>
                        </div>
                    </div>
                    
                    <!-- Email -->
                    <div class="flex items-start">
                        <div class="bg-primary-100 w-12 h-12 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                            <i class="fas fa-envelope text-primary-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Email</h3>
                            <p class="text-gray-600">
                                <a href="mailto:contact@al-amal.org" class="hover:text-primary-600 transition-colors">
                                    contact@al-amal.org
                                </a>
                            </p>
                        </div>
                    </div>
                    
                    <!-- Hours -->
                    <div class="flex items-start">
                        <div class="bg-secondary-100 w-12 h-12 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                            <i class="fas fa-clock text-secondary-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Horaires d'ouverture</h3>
                            <div class="text-gray-600 space-y-1">
                                <p>Lundi - Vendredi : 9h00 - 17h00</p>
                                <p>Samedi : 9h00 - 12h00</p>
                                <p>Dimanche : Fermé</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Social Media -->
                    <div class="flex items-start">
                        <div class="bg-primary-100 w-12 h-12 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                            <i class="fas fa-share-alt text-primary-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Réseaux Sociaux</h3>
                            <div class="flex space-x-4">
                                <a href="#" class="text-blue-600 hover:text-blue-700 text-2xl transition-colors">
                                    <i class="fab fa-facebook"></i>
                                </a>
                                <a href="#" class="text-sky-400 hover:text-sky-500 text-2xl transition-colors">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="#" class="text-pink-600 hover:text-pink-700 text-2xl transition-colors">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="#" class="text-blue-700 hover:text-blue-800 text-2xl transition-colors">
                                    <i class="fab fa-linkedin"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Nous Trouver</h2>
            <p class="text-lg text-gray-600">Notre localisation sur la carte</p>
        </div>
        
        <!-- Map Placeholder -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="h-96 bg-gray-200 flex items-center justify-center">
                <div class="text-center text-gray-500">
                    <i class="fas fa-map-marked-alt text-6xl mb-4"></i>
                    <p class="text-xl font-semibold">Carte Interactive</p>
                    <p class="text-sm">Intégration Google Maps à configurer</p>
                </div>
            </div>
        </div>
        
        <!-- Directions -->
        <div class="mt-8 bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-xl font-semibold text-gray-900 mb-4">Comment nous rejoindre</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="flex items-start">
                    <i class="fas fa-car text-primary-600 text-xl mr-3 mt-1"></i>
                    <div>
                        <h4 class="font-semibold text-gray-900">En voiture</h4>
                        <p class="text-sm text-gray-600">Parking disponible sur place</p>
                    </div>
                </div>
                
                <div class="flex items-start">
                    <i class="fas fa-bus text-secondary-600 text-xl mr-3 mt-1"></i>
                    <div>
                        <h4 class="font-semibold text-gray-900">En transport public</h4>
                        <p class="text-sm text-gray-600">Arrêt de bus à 100m</p>
                    </div>
                </div>
                
                <div class="flex items-start">
                    <i class="fas fa-walking text-primary-600 text-xl mr-3 mt-1"></i>
                    <div>
                        <h4 class="font-semibold text-gray-900">Accessibilité</h4>
                        <p class="text-sm text-gray-600">Local accessible PMR</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Questions Fréquentes</h2>
            <p class="text-lg text-gray-600">Trouvez rapidement les réponses à vos questions</p>
        </div>
        
        <div class="space-y-6">
            <div class="bg-gray-50 p-6 rounded-lg">
                <button class="faq-toggle flex items-center justify-between w-full text-left" data-target="faq-1">
                    <h3 class="text-lg font-semibold text-gray-900">Comment puis-je bénéficier de vos services ?</h3>
                    <i class="fas fa-chevron-down text-gray-500 transition-transform"></i>
                </button>
                <div id="faq-1" class="faq-content hidden mt-4 text-gray-600">
                    <p>Vous pouvez nous contacter directement par téléphone ou email pour un premier entretien. 
                    Nous évaluerons ensemble vos besoins et vous orienterons vers les services les plus adaptés. 
                    Nos services sont gratuits et ouverts à tous.</p>
                </div>
            </div>
            
            <div class="bg-gray-50 p-6 rounded-lg">
                <button class="faq-toggle flex items-center justify-between w-full text-left" data-target="faq-2">
                    <h3 class="text-lg font-semibold text-gray-900">Quels documents dois-je apporter lors du premier rendez-vous ?</h3>
                    <i class="fas fa-chevron-down text-gray-500 transition-transform"></i>
                </button>
                <div id="faq-2" class="faq-content hidden mt-4 text-gray-600">
                    <p>Apportez une pièce d'identité et tous documents relatifs à votre situation 
                    (justificatifs de domicile, situation familiale, ressources, etc.). 
                    Notre équipe vous guidera selon vos besoins spécifiques.</p>
                </div>
            </div>
            
            <div class="bg-gray-50 p-6 rounded-lg">
                <button class="faq-toggle flex items-center justify-between w-full text-left" data-target="faq-3">
                    <h3 class="text-lg font-semibold text-gray-900">Proposez-vous des formations certifiantes ?</h3>
                    <i class="fas fa-chevron-down text-gray-500 transition-transform"></i>
                </button>
                <div id="faq-3" class="faq-content hidden mt-4 text-gray-600">
                    <p>Oui, nous proposons des formations qualifiantes en partenariat avec des organismes certifiés. 
                    Ces formations peuvent déboucher sur des certifications reconnues par les employeurs 
                    et améliorer vos chances d'insertion professionnelle.</p>
                </div>
            </div>
            
            <div class="bg-gray-50 p-6 rounded-lg">
                <button class="faq-toggle flex items-center justify-between w-full text-left" data-target="faq-4">
                    <h3 class="text-lg font-semibold text-gray-900">Comment devenir bénévole ?</h3>
                    <i class="fas fa-chevron-down text-gray-500 transition-transform"></i>
                </button>
                <div id="faq-4" class="faq-content hidden mt-4 text-gray-600">
                    <p>Contactez-nous pour un entretien de découverte. Nous discuterons de vos motivations, 
                    compétences et disponibilités. Une formation d'accueil vous sera proposée avant de 
                    commencer votre engagement bénévole.</p>
                </div>
            </div>
            
            <div class="bg-gray-50 p-6 rounded-lg">
                <button class="faq-toggle flex items-center justify-between w-full text-left" data-target="faq-5">
                    <h3 class="text-lg font-semibold text-gray-900">Mes données personnelles sont-elles protégées ?</h3>
                    <i class="fas fa-chevron-down text-gray-500 transition-transform"></i>
                </button>
                <div id="faq-5" class="faq-content hidden mt-4 text-gray-600">
                    <p>Absolument. Nous respectons strictement la confidentialité et la protection des données. 
                    Vos informations ne sont utilisées que dans le cadre de l'accompagnement social et 
                    ne sont jamais transmises à des tiers sans votre accord.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // FAQ Toggle functionality
    const faqToggles = document.querySelectorAll('.faq-toggle');
    
    faqToggles.forEach(toggle => {
        toggle.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const content = document.getElementById(targetId);
            const icon = this.querySelector('i');
            
            // Close all other FAQ items
            faqToggles.forEach(otherToggle => {
                if (otherToggle !== this) {
                    const otherTargetId = otherToggle.getAttribute('data-target');
                    const otherContent = document.getElementById(otherTargetId);
                    const otherIcon = otherToggle.querySelector('i');
                    
                    otherContent.classList.add('hidden');
                    otherIcon.classList.remove('rotate-180');
                }
            });
            
            // Toggle current FAQ item
            content.classList.toggle('hidden');
            icon.classList.toggle('rotate-180');
        });
    });
    
    // Form submission
    const contactForm = document.querySelector('form');
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Here you would typically submit the form data
        alert('Merci pour votre message ! Nous vous recontacterons dans les plus brefs délais.');
        
        // Reset form
        this.reset();
    });
});
</script>

<style>
.faq-toggle i {
    transition: transform 0.3s ease;
}

.rotate-180 {
    transform: rotate(180deg);
}
</style>
@endsection
