<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Http\Resources\Me\MeSessionResource;
use App\Http\Requests\Me\MeChangePasswordRequest;

use App\Models\UserSession;

use Illuminate\Support\Facades\Hash;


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

    public function changePassword(MeChangePasswordRequest $request)
    {
        $user = $request->user();

        // Verificar que contraseña sea la misma
        if (! Hash::check(
            $request->current_password,
            $user->password
        )) {

            return response()->json([
                'message' => 'La contraseña actual es incorrecta.'
            ], 422);
        }

        // Evitar repetir misma contraseña
        if (
            Hash::check(
                $request->password,
                $user->password
            )
        ) {

            return response()->json([
                'message' =>
                'La nueva contraseña debe ser diferente a la actual.'
            ], 422);
        }

        // Guardamos la contraseña
        $user->update([

            'password' => Hash::make(
                $request->password
            ),

        ]);

        // Cerramos las demás sesiones
        $currentToken = $request
            ->user()
            ->currentAccessToken();

        UserSession::where('user_id', $user->id)

            ->whereNull('revoked_at')

            ->where(
                'personal_access_token_id',
                '!=',
                $currentToken->id
            )

            ->update([

                'revoked_at' => now(),

            ]);

        $user->tokens()

            ->where(
                'id',
                '!=',
                $currentToken->id
            )

            ->delete();

        return response()->json([

            'message' =>
            'Contraseña actualizada correctamente. Las demás sesiones fueron cerradas.',

        ]);

    }
}
