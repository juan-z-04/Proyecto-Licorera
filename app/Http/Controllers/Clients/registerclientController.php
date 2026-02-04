<?php

namespace App\Http\Controllers\Clients;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\Clients;

class registerclientController extends Controller
{
    public function showRegisterForm()
    {
        return view('clients.register');
    }

   public function register(Request $request)
   {
    $request->validate([
        'name'     => 'required|string|max:255',
        'email'    => 'required|email|unique:clients,email',
        'password' => 'required|min:8|confirmed',
    ]);

    $client = Clients::create([
        'name'   => $request->name,
        'email'  => $request->email,
        'password' => Hash::make($request->password),
        'active' => true,
    ]);

    Auth::guard('client')->login($client);

    // mensaje de registro exitoso
    return redirect()
        ->view('home')
        ->with('success', 'Registro exitoso. ¡Bienvenido!');
   }

}
