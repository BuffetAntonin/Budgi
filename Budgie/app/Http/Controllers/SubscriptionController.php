<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function checkout(Request $request)
    {
        $user = $request->user();
        $priceId = 'price_1TdQy1Ao46vKbovwzHzwhGYi'; 

        // Crée la session de paiement et redirige vers Stripe Checkout
        return $user->newSubscription('default', $priceId)
            ->checkout([
                // On redirige vers une nouvelle route spécifique en cas de succès
                'success_url' => route('subscription.success'),
                'cancel_url' => route('dashboard') . '?checkout=cancel',
            ]);
    }

    // Nouvelle méthode exécutée au retour de Stripe
    public function success(Request $request)
    {
        $user = $request->user();

        // 1. On met à jour ta colonne personnalisée
        $user->subscription_plan = 'PREMIUM';
        
        // 2. On sauvegarde dans la base de données
        $user->save();

        // 3. On redirige vers le dashboard
        return redirect()->route('dashboard');
    }

    public function cancel(Request $request)
    {
        $user = $request->user();

        // On vérifie si l'utilisateur a bien un abonnement actif
        if ($user->subscribed('default')) {
            
            // Annule l'abonnement à la fin de la période de facturation en cours
            $user->subscription('default')->cancel();

            // (Optionnel) Si tu veux annuler IMMÉDIATEMENT sans attendre la fin du mois, utilise plutôt :
            // $user->subscription('default')->cancelNow();

            // On met à jour ta colonne personnalisée
            $user->subscription_plan = 'FREE'; // ou 'STANDARD' selon ce que tu as dans ta DB
            $user->save();
        }

        // On redirige vers la page précédente avec un message flash de succès
        return redirect()->back()->with('success', 'Votre abonnement a été annulé avec succès.');
    }
}