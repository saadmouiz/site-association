<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PageController extends Controller
{
    /**
     * Display the about page.
     */
    public function about()
    {
        return view('about');
    }
    
    /**
     * Display the activities page.
     */
    public function activities()
    {
        return view('activities');
    }
    
    /**
     * Display the support page.
     */
    public function support()
    {
        return view('support');
    }
    
    /**
     * Display the donate page.
     */
    public function donate()
    {
        return view('donate');
    }
    
    /**
     * Display the partner page.
     */
    public function partner()
    {
        return view('partner');
    }
    
    /**
     * Display the contact page.
     */
    public function contact()
    {
        return view('contact');
    }
    
    /**
     * Handle contact form submission.
     */
    public function contactSubmit(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
            'privacy' => 'required|accepted',
        ]);
        
        // Here you would typically send an email or save to database
        // For now, we'll just redirect with a success message
        
        return redirect()->route('contact')
            ->with('success', 'Votre message a été envoyé avec succès. Nous vous recontacterons dans les plus brefs délais.');
    }
    
    /**
     * Handle volunteer form submission.
     */
    public function volunteerSubmit(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'skills' => 'nullable|string|max:1000',
            'availability' => 'nullable|string|max:500',
            'motivation' => 'required|string|max:1000',
            'terms' => 'required|accepted',
        ]);
        
        // Here you would typically save to database and send notification
        
        return redirect()->route('support')
            ->with('success', 'Votre candidature bénévole a été envoyée avec succès. Nous vous contacterons prochainement.');
    }
    
    /**
     * Handle donation form submission.
     */
    public function donateSubmit(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:5',
            'donation_type' => 'required|in:one-time,monthly',
            'donor_first_name' => 'required|string|max:255',
            'donor_last_name' => 'required|string|max:255',
            'donor_email' => 'required|email|max:255',
            'donor_phone' => 'nullable|string|max:20',
            'donor_address' => 'nullable|string|max:500',
            'message' => 'nullable|string|max:1000',
            'privacy_consent' => 'required|accepted',
            'newsletter' => 'nullable|boolean',
        ]);
        
        // Here you would typically:
        // 1. Save donation to database
        // 2. Redirect to payment gateway
        // 3. Handle payment confirmation
        
        // For now, simulate redirect to payment
        return redirect()->route('donate')
            ->with('success', 'Redirection vers le paiement sécurisé...')
            ->with('donation_data', $validated);
    }
    
    /**
     * Handle partnership form submission.
     */
    public function partnerSubmit(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'company_sector' => 'required|string|max:255',
            'company_size' => 'nullable|string|max:50',
            'website' => 'nullable|url|max:255',
            'contact_name' => 'required|string|max:255',
            'contact_position' => 'required|string|max:255',
            'contact_email' => 'required|email|max:255',
            'contact_phone' => 'nullable|string|max:20',
            'partnership_type' => 'required|array',
            'partnership_type.*' => 'string|in:financial,skills,strategic,recruitment',
            'objectives' => 'required|string|max:2000',
            'budget_range' => 'nullable|string|max:50',
            'privacy_partner' => 'required|accepted',
        ]);
        
        // Here you would typically save to database and notify the team
        
        return redirect()->route('partner')
            ->with('success', 'Votre demande de partenariat a été envoyée avec succès. Notre équipe vous contactera prochainement.');
    }
}
