<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // Inscription

    public function showInscription()
    {
        return view('inscription');
    }

    public function storeInscription(Request $request)
    {
        $request->validate([
            'last_name'             => 'required|string|max:100',
            'first_name'            => 'required|string|max:100',
            'email'                 => 'required|email|unique:users,email',
            'password'              => 'required|min:8|confirmed',
        ], [
            'last_name.required'          => 'Le nom est obligatoire.',
            'first_name.required'         => 'Le prénom est obligatoire.',
            'email.required'              => 'L\'email est obligatoire.',
            'email.email'                 => 'L\'email n\'est pas valide.',
            'email.unique'                => 'Cet email est déjà utilisé.',
            'password.required'           => 'Le mot de passe est obligatoire.',
            'password.min'                => 'Le mot de passe doit faire au moins 8 caractères.',
            'password.confirmed'          => 'Les mots de passe ne correspondent pas.',
        ]);

        $user = User::create([
            'first_name'    => $request->first_name,
            'last_name'     => $request->last_name,
            'email'         => $request->email,
            'password_hash' => Hash::make($request->password),
        ]);

        //event(new Registered($user));

        Auth::login($user);

        //return redirect()->route('verification.notice');
        return redirect()->route('dashboard');
    }

    // Connexion

    public function showLogin()
    {
        return view('login');
    }

    public function storeLogin(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            'email.required'    => 'L\'email est obligatoire.',
            'email.email'       => 'L\'email n\'est pas valide.',
            'password.required' => 'Le mot de passe est obligatoire.',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()
            ->withInput($request->only('email'))
            ->with('error', 'Email ou mot de passe incorrect.');
    }

    // Déconnexion

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function editProfile()
    {
        return view('profil-edit');
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8|confirmed',
        ], [
            'first_name.required' => 'Le prénom est obligatoire.',
            'last_name.required' => 'Le nom est obligatoire.',
            'email.required' => 'L\'email est obligatoire.',
            'email.email' => 'L\'email n\'est pas valide.',
            'email.unique' => 'Cet email est déjà utilisé.',
            'password.min' => 'Le mot de passe doit faire au moins 8 caractères.',
            'password.confirmed' => 'Les mots de passe ne correspondent pas.',
        ]);

        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password_hash = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('profil')->with('success', 'Profil mis à jour avec succès.');
    }

    public function destroyProfile(Request $request)
    {
        $user = Auth::user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Votre compte a bien été supprimé.');
    }

    public function resendVerificationEmail(Request $request)
    {
        $request->user()->sendEmailVerificationNotification();

        return back()->with('success', 'Un nouvel e-mail de vérification a été envoyé.');
    }
}