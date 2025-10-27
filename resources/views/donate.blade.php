@extends('layouts.app')

@section('title', 'Faire un Don - Association Initiative Al Amal')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-primary-600 to-secondary-600 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-6">Faire un Don</h1>
        <p class="text-xl max-w-3xl mx-auto">
            Votre générosité nous permet de poursuivre notre mission d'intégration sociale. 
            Chaque don, quelle que soit sa taille, fait la différence.
        </p>
    </div>
</section>

<!-- Montants Suggérés -->
<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Choisissez Votre Don</h2>
            <p class="text-lg text-gray-600">Sélectionnez un montant ou personnalisez votre contribution</p>
        </div>
        
        <!-- Donation Form -->
        <div class="bg-gray-50 p-8 rounded-lg shadow-lg">
            <form action="#" method="POST" id="donation-form">
                @csrf
                
                <!-- Amount Selection -->
                <div class="mb-8">
                    <label class="block text-lg font-semibold text-gray-900 mb-4">Montant du don</label>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                        <button type="button" class="amount-btn bg-white border-2 border-gray-300 hover:border-primary-500 hover:bg-primary-50 p-4 rounded-lg text-center transition-all" data-amount="25">
                            <div class="text-2xl font-bold text-gray-900">25€</div>
                            <div class="text-sm text-gray-600">Kit formation</div>
                        </button>
                        <button type="button" class="amount-btn bg-white border-2 border-gray-300 hover:border-primary-500 hover:bg-primary-50 p-4 rounded-lg text-center transition-all" data-amount="50">
                            <div class="text-2xl font-bold text-gray-900">50€</div>
                            <div class="text-sm text-gray-600">3h accompagnement</div>
                        </button>
                        <button type="button" class="amount-btn bg-white border-2 border-gray-300 hover:border-primary-500 hover:bg-primary-50 p-4 rounded-lg text-center transition-all" data-amount="100">
                            <div class="text-2xl font-bold text-gray-900">100€</div>
                            <div class="text-sm text-gray-600">Formation complète</div>
                        </button>
                        <button type="button" class="amount-btn bg-white border-2 border-gray-300 hover:border-primary-500 hover:bg-primary-50 p-4 rounded-lg text-center transition-all" data-amount="200">
                            <div class="text-2xl font-bold text-gray-900">200€</div>
                            <div class="text-sm text-gray-600">1 mois suivi</div>
                        </button>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <label for="custom-amount" class="text-gray-700 font-medium">Autre montant :</label>
                        <input type="number" id="custom-amount" name="amount" min="5" step="1" 
                               class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                               placeholder="Montant personnalisé en €">
                    </div>
                </div>
                
                <!-- Donation Type -->
                <div class="mb-8">
                    <label class="block text-lg font-semibold text-gray-900 mb-4">Type de don</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="relative">
                            <input type="radio" id="one-time" name="donation_type" value="one-time" checked
                                   class="sr-only peer">
                            <label for="one-time" class="flex items-center p-4 bg-white border-2 border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50 peer-checked:border-primary-500 peer-checked:bg-primary-50">
                                <div class="flex-1">
                                    <div class="font-semibold text-gray-900">Don ponctuel</div>
                                    <div class="text-sm text-gray-600">Un don unique pour soutenir nos actions</div>
                                </div>
                                <i class="fas fa-hand-holding-heart text-2xl text-primary-600"></i>
                            </label>
                        </div>
                        
                        <div class="relative">
                            <input type="radio" id="monthly" name="donation_type" value="monthly"
                                   class="sr-only peer">
                            <label for="monthly" class="flex items-center p-4 bg-white border-2 border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50 peer-checked:border-secondary-500 peer-checked:bg-secondary-50">
                                <div class="flex-1">
                                    <div class="font-semibold text-gray-900">Don mensuel</div>
                                    <div class="text-sm text-gray-600">Un soutien régulier pour plus d'impact</div>
                                </div>
                                <i class="fas fa-calendar-alt text-2xl text-secondary-600"></i>
                            </label>
                        </div>
                    </div>
                </div>
                
                <!-- Donor Information -->
                <div class="mb-8">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Vos informations</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="donor_first_name" class="block text-sm font-medium text-gray-700 mb-2">Prénom *</label>
                            <input type="text" id="donor_first_name" name="donor_first_name" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        </div>
                        
                        <div>
                            <label for="donor_last_name" class="block text-sm font-medium text-gray-700 mb-2">Nom *</label>
                            <input type="text" id="donor_last_name" name="donor_last_name" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        </div>
                        
                        <div>
                            <label for="donor_email" class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                            <input type="email" id="donor_email" name="donor_email" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        </div>
                        
                        <div>
                            <label for="donor_phone" class="block text-sm font-medium text-gray-700 mb-2">Téléphone</label>
                            <input type="tel" id="donor_phone" name="donor_phone"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        </div>
                        
                        <div class="md:col-span-2">
                            <label for="donor_address" class="block text-sm font-medium text-gray-700 mb-2">Adresse (pour le reçu fiscal)</label>
                            <textarea id="donor_address" name="donor_address" rows="2"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                                      placeholder="Adresse complète pour l'envoi du reçu fiscal"></textarea>
                        </div>
                    </div>
                </div>
                
                <!-- Message -->
                <div class="mb-8">
                    <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Message (optionnel)</label>
                    <textarea id="message" name="message" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                              placeholder="Un message pour nous accompagner votre don..."></textarea>
                </div>
                
                <!-- Tax Receipt -->
                <div class="mb-8 p-4 bg-blue-50 rounded-lg border border-blue-200">
                    <div class="flex items-start">
                        <i class="fas fa-info-circle text-blue-600 mt-1 mr-3"></i>
                        <div>
                            <h4 class="font-semibold text-blue-900 mb-2">Avantage fiscal</h4>
                            <p class="text-sm text-blue-800">
                                Votre don ouvre droit à une réduction d'impôt de 66% du montant versé, 
                                dans la limite de 20% de votre revenu imposable. Un reçu fiscal vous sera envoyé.
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Privacy Consent -->
                <div class="mb-8">
                    <div class="flex items-start">
                        <input type="checkbox" id="privacy_consent" name="privacy_consent" required
                               class="mt-1 h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                        <label for="privacy_consent" class="ml-2 text-sm text-gray-700">
                            J'accepte que mes données personnelles soient utilisées pour le traitement de mon don 
                            et l'envoi du reçu fiscal. Je peux exercer mes droits en contactant l'association. *
                        </label>
                    </div>
                </div>
                
                <!-- Newsletter -->
                <div class="mb-8">
                    <div class="flex items-start">
                        <input type="checkbox" id="newsletter" name="newsletter"
                               class="mt-1 h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                        <label for="newsletter" class="ml-2 text-sm text-gray-700">
                            Je souhaite recevoir la newsletter de l'association pour suivre l'impact de mon don
                        </label>
                    </div>
                </div>
                
                <!-- Submit Button -->
                <div class="text-center">
                    <button type="submit" class="bg-gradient-to-r from-primary-600 to-secondary-600 hover:from-primary-700 hover:to-secondary-700 text-white font-semibold py-4 px-12 rounded-lg text-lg transition-all transform hover:scale-105">
                        <i class="fas fa-heart mr-3"></i>
                        Finaliser mon don
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Payment Methods -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Moyens de Paiement</h2>
            <p class="text-lg text-gray-600">Des solutions sécurisées pour votre don</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Online Payment -->
            <div class="bg-white p-8 rounded-lg shadow-md text-center">
                <div class="bg-primary-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-credit-card text-2xl text-primary-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Paiement en Ligne</h3>
                <p class="text-gray-600 mb-4">
                    Carte bancaire, PayPal - Paiement sécurisé SSL
                </p>
                <div class="flex justify-center space-x-2">
                    <i class="fab fa-cc-visa text-2xl text-blue-600"></i>
                    <i class="fab fa-cc-mastercard text-2xl text-red-600"></i>
                    <i class="fab fa-paypal text-2xl text-blue-500"></i>
                </div>
            </div>
            
            <!-- Bank Transfer -->
            <div class="bg-white p-8 rounded-lg shadow-md text-center">
                <div class="bg-secondary-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-university text-2xl text-secondary-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Virement Bancaire</h3>
                <p class="text-gray-600 mb-4">
                    Pour les dons importants ou réguliers
                </p>
                <div class="text-sm text-gray-600">
                    <p><strong>IBAN :</strong> FR76 XXXX XXXX XXXX XXXX XXXX XXX</p>
                    <p><strong>BIC :</strong> XXXXXXXX</p>
                </div>
            </div>
            
            <!-- Check -->
            <div class="bg-white p-8 rounded-lg shadow-md text-center">
                <div class="bg-primary-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-money-check text-2xl text-primary-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Chèque</h3>
                <p class="text-gray-600 mb-4">
                    À l'ordre de l'association
                </p>
                <div class="text-sm text-gray-600">
                    <p>Association Initiative Al Amal</p>
                    <p>Adresse à définir</p>
                    <p>Ville, Code Postal</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Transparency -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Transparence Financière</h2>
            <p class="text-lg text-gray-600">Comment vos dons sont utilisés</p>
        </div>
        
        <div class="max-w-4xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
                <div class="text-center">
                    <div class="bg-primary-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold text-primary-600">80%</span>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Actions Sociales</h3>
                    <p class="text-gray-600">Programmes d'accompagnement et formations</p>
                </div>
                
                <div class="text-center">
                    <div class="bg-secondary-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold text-secondary-600">15%</span>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Fonctionnement</h3>
                    <p class="text-gray-600">Locaux, équipement et ressources humaines</p>
                </div>
                
                <div class="text-center">
                    <div class="bg-primary-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold text-primary-600">5%</span>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Collecte de Fonds</h3>
                    <p class="text-gray-600">Communication et recherche de financements</p>
                </div>
            </div>
            
            <div class="bg-gray-50 p-8 rounded-lg">
                <h3 class="text-xl font-semibold text-gray-900 mb-4 text-center">Nos Engagements</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="flex items-start">
                        <i class="fas fa-check-circle text-primary-600 mt-1 mr-3"></i>
                        <div>
                            <h4 class="font-semibold text-gray-900">Rapport Annuel</h4>
                            <p class="text-sm text-gray-600">Publication annuelle de nos comptes et réalisations</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <i class="fas fa-check-circle text-primary-600 mt-1 mr-3"></i>
                        <div>
                            <h4 class="font-semibold text-gray-900">Suivi Personnalisé</h4>
                            <p class="text-sm text-gray-600">Informations régulières sur l'impact de votre don</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <i class="fas fa-check-circle text-primary-600 mt-1 mr-3"></i>
                        <div>
                            <h4 class="font-semibold text-gray-900">Contrôle Externe</h4>
                            <p class="text-sm text-gray-600">Audit annuel par un expert-comptable indépendant</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <i class="fas fa-check-circle text-primary-600 mt-1 mr-3"></i>
                        <div>
                            <h4 class="font-semibold text-gray-900">Utilisation Optimale</h4>
                            <p class="text-sm text-gray-600">Maximum de ressources consacrées à la mission sociale</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const amountButtons = document.querySelectorAll('.amount-btn');
    const customAmountInput = document.getElementById('custom-amount');
    
    // Handle amount button clicks
    amountButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove selected class from all buttons
            amountButtons.forEach(btn => {
                btn.classList.remove('border-primary-500', 'bg-primary-50');
                btn.classList.add('border-gray-300');
            });
            
            // Add selected class to clicked button
            this.classList.remove('border-gray-300');
            this.classList.add('border-primary-500', 'bg-primary-50');
            
            // Set the amount in the custom input
            const amount = this.getAttribute('data-amount');
            customAmountInput.value = amount;
        });
    });
    
    // Handle custom amount input
    customAmountInput.addEventListener('input', function() {
        if (this.value) {
            // Remove selection from all preset buttons
            amountButtons.forEach(btn => {
                btn.classList.remove('border-primary-500', 'bg-primary-50');
                btn.classList.add('border-gray-300');
            });
        }
    });
    
    // Form submission
    document.getElementById('donation-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const amount = customAmountInput.value;
        const donationType = document.querySelector('input[name="donation_type"]:checked').value;
        
        if (!amount || amount < 5) {
            alert('Veuillez sélectionner un montant d\'au moins 5€');
            return;
        }
        
        // Here you would typically redirect to payment processor
        alert(`Redirection vers le paiement sécurisé pour un don ${donationType === 'monthly' ? 'mensuel' : 'ponctuel'} de ${amount}€`);
        
        // For now, just show a success message
        // In production, this would redirect to payment gateway
    });
});
</script>
@endsection
