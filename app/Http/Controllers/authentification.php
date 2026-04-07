<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class Authentification extends Controller
{
    public function showLogin()
    {
        return view('login');
    }
    public function login(Request $request)
    {
        // Validation des données du formulaire
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Tentative d'authentification avec la garde 'admin'
        if (Auth::guard('admin')->attempt($credentials)) {
            // Régénération de la session pour éviter les attaques de fixation de session
            $request->session()->regenerate();

            // Redirection vers le tableau de bord
            return redirect()->intended(route('dashboard'));
        }

        // En cas d'échec, renvoyer une erreur de validation
        throw ValidationException::withMessages([
            'email' => __('auth.failed'),
        ]);
    }

   public function logoutAdmin(Request $request)
{
    Auth::guard('admin')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('admin.login');
}

    public function showclientlogin(){
        return view("clientlogin");
    }
    public function loginclient( Request $request){
          $credentials = $request->validate([
        'phone' => 'required',
        'passport_number' => 'required',
    ]);

    // You can either use attempt() or manually authenticate
    $client = \App\Models\Client::where('phone', $credentials['phone'])
                ->where('passport_number', $credentials['passport_number'])
                ->first();

    if ($client) {
        Auth::guard('client')->login($client); // Start session

        $request->session()->regenerate(); // Prevent session fixation

        return redirect()->intended(route('client.dashboard'));
    }

    throw ValidationException::withMessages([
        'phone' => ['Les informations sont incorrectes.'],
    ]);
    }

    public function logoutClient(Request $request)
    {
        Auth::guard('client')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('client.login');
    }
}
