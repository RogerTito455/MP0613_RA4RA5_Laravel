<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateUrl
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $url = $request->input('img_url');

        // si la url de la imagen no es correcta, volver a welcome con error
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            return redirect('/')->withInput()->with('error', 'La URL de la imagen no es correcta');
        }

        return $next($request);
    }
}
