<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Http\Resources\Me\MeSessionResource;
use App\Models\UserSession;

class MeSecurityController extends Controller
{

    public function index(Request $request)
    {
        $sessions = UserSession::query()

            ->where('user_id', $request->user()->id)

            ->whereNull('revoked_at')

            ->latest('last_activity_at')

            ->get();

        return MeSessionResource::collection($sessions);
    }

    public function destroy(
        Request $request,
        UserSession $session
    ) {
        abort_unless(
            $session->user_id === $request->user()->id,
            403
        );

        if ($session->personal_access_token_id) {

            $session->token()?->delete();
        }

        $session->update([
            'revoked_at' => now(),
        ]);

        return response()->json([
            'message' => 'Sesión cerrada correctamente.'
        ]);
    }

    public function delete(Request $request)
    {
        $currentTokenId = $request->user()->currentAccessToken()->id;

        $sessions = UserSession::where('user_id', $request->user()->id)
            ->whereNull('revoked_at')
            ->where('personal_access_token_id', '!=', $currentTokenId)
            ->get();

        foreach ($sessions as $session) {

            $session->token()?->delete();

            $session->update([
                'revoked_at' => now(),
            ]);
        }

        return response()->json([
            'message' => 'Las demás sesiones fueron cerradas.'
        ]);
    }

    public function changePassword(Request $request)
    {
        return response()->json([
            'message' => 'rico mcpato'
        ], 400);
    }
}
