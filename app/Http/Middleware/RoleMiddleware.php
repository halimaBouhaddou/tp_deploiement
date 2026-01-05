<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Gère une requête entrante.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Vérifie si l'utilisateur est connecté et si son rôle correspond
        if (!$request->user() || $request->user()->role !== $role) {
            // Si l'utilisateur n'a pas le bon rôle, on le redirige ou on affiche une erreur 403
            abort(403, "Action non autorisée. Vous n'avez pas le rôle : " . $role);
        }

        return $next($request);
    }
}
