<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificaEdat
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $edat = $request->query('edat');
        
        if ($edat < 18 || is_null($edat)) {
            abort(403, 'Accés denegat: Ets menor d\'edat');
        }

        return $next($request);
    }
}
