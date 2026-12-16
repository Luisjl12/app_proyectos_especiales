<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\RateLimiter; 
use Illuminate\Support\Str; 
use Illuminate\Validation\ValidationException; 
use Inertia\Inertia; 

class LoginController extends Controller
{
    public function create()
    {
        return inertia::render('Auth\login'); 
    }

    public function store(Request $request)
    {
        $credenciales = $request->validate([
            'email' => ['required', 'string', 'email'], 
            'password'=>['required', 'string'], 
        ]); 

        $llave= Str::lower($credenciales['email']) .'|'.$request->ip(); 

        if(RateLimiter::tooManyAttempts($llave, 5)){
            throw ValidationException::withMessage([
                'email'=>'Demasiados intentos. Espera '.RateLimiter::availableIn($llave). ' Segundos.', 
            ]);
        }

        if (! Auth::attempt($credenciales, $request->boolean('remember'))) {
            RateLimiter::hit($llave, 60);

            throw ValidationException::withMessages([
                'email' => 'Correo o contraseña incorrectos.',
            ]);
        }

        RateLimiter::clear($llave);
        $request->session()->Regenerate(); 

        return redirect()->intended(route('dashboard')); 
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login'); 
    }
}
