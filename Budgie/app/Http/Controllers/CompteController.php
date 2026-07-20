<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Account;

class CompteController extends Controller
{
    public function index()
    {
        $accounts = Account::where('user_id', Auth::id())->get();
        return view('comptes', compact('accounts'));
    }

    public function create()
    {
        $user = Auth::user();

        // Vérification : Non-premium et déjà 3 comptes ou plus
        if (!$user->subscribed('default') && Account::where('user_id', $user->id)->count() >= 3) {
            return redirect()->route('dashboard')
                ->withErrors(['error' => 'Vous avez atteint la limite de 3 comptes. Passez Premium pour en créer de nouveaux !']);
        }

        return view('Nouveaucompte');
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        // Double vérification au moment de la sauvegarde
        if (!$user->subscribed('default') && Account::where('user_id', $user->id)->count() >= 3) {
            return redirect()->route('dashboard')
                ->withErrors(['error' => 'Vous avez atteint la limite de 3 comptes. Passez Premium pour en créer de nouveaux !']);
        }

        $request->validate([
            'short_name'    => 'required|string|max:50',
            'description'   => 'nullable|string',
            'creation_date' => 'required|date',
            'interest_rate' => 'nullable|numeric|min:0|max:100',
            'tax_rate'      => 'nullable|numeric|min:0|max:100',
        ], [
            'short_name.required'    => 'Le nom court est obligatoire.',
            'creation_date.required' => 'La date de création est obligatoire.',
            'creation_date.date'     => 'La date n\'est pas valide.',
            'interest_rate.numeric'  => 'Le taux de rémunération doit être un nombre.',
            'tax_rate.numeric'       => 'Le taux d\'imposition doit être un nombre.',
        ]);

        Account::create([
            'user_id'       => $user->id,
            'short_name'    => $request->short_name,
            'description'   => $request->description,
            'creation_date' => $request->creation_date,
            'interest_rate' => $request->interest_rate ?? 0,
            'tax_rate'      => $request->tax_rate ?? 0,
        ]);

        return redirect()->route('dashboard')->with('success', 'Compte créé avec succès.');
    }
}