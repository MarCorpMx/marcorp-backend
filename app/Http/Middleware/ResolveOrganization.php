<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

use Illuminate\Support\Facades\Log;

class ResolveOrganization
{
    public function handle(Request $request, Closure $next)
    {
        $organizationId = $request->header('X-Organization-Id');


        if (!$organizationId) {
            return response()->json([
                'message' => 'Organización no especificada'
            ], 400);
        }

        /*$organization = \App\Models\Organization::find($organizationId);
        if (!$organization) {
            return response()->json([
                'message' => 'Organización inválida'
            ], 404);
        }*/

        // Margarita (implementacion 11/08/2016)
        $organization = $request->user()
            ->organizations()
            ->where('organizations.id', $organizationId)
            ->first();

        if (!$organization) {
            return response()->json([
                'message' => 'Organización inválida'
            ], 404);
        }

        $request->attributes->set('organization', $organization);

        return $next($request);
    }
}
