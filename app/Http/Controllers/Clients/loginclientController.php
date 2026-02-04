<?php

namespace App\Http\Controllers\clients;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class loginclientController extends Controller
{
    public function showLoginForm()
    {
        return view('clients.login');
    }

   public function login(Request $request)
   { 
        $credentials = $request->validate([
            'email'    => ['required','email'],
            'password' => ['required'],
        ]);

        if (Auth::guard('client')->attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            // mensaje de éxito
            return redirect()
                ->view('home')
                ->with('success', 'Inicio de sesión exitoso');
            // o: ->with('status', 'Inicio de sesión exitoso');
        }

        return back()->withErrors([
            'email' => 'Credenciales incorrectas',
        ])->onlyInput('email');
    }
}
