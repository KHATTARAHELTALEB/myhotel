<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Client;

class ClientProfileController extends Controller
{
    public function show()
    {
        $client = Auth::guard('client')->user();
        return view('client.profile', compact('client'));
    }

    public function update(Request $request)
    {
        $client = Auth::guard('client')->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:clients,email,' . $client->id,
            'phone' => 'required|string|max:20',
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|min:8|confirmed',
        ]);

        $client->name = $request->name;
        $client->email = $request->email;
        $client->phone = $request->phone;

        if ($request->filled('current_password')) {
            if (!Hash::check($request->current_password, $client->password)) {
                return back()->withErrors(['current_password' => 'Le mot de passe actuel est incorrect.']);
            }
            $client->password = Hash::make($request->new_password);
        }

        $client->save();

        return back()->with('success', 'Profil mis à jour avec succès.');
    }
}
