<?php 

namespace App\Http\Middleware; 

use Closure; 
use Illuminate\Http\Request; 

class verificarRol
{
    public function handle(Request $request, Cloruse $next, string ...$roles)
    {
        abort_unless(in_array($request->user()?->role?->nombre, $roles, true), 403); 

        return $next($request); 
    }
}