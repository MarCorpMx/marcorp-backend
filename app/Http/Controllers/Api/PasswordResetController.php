<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Services\PasswordResetService;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class PasswordResetController extends Controller
{

    public function __construct(
        private PasswordResetService $passwordResetService
    ) {}

    public function sendResetLink(
        ForgotPasswordRequest $request
    ): JsonResponse {

        // Honeypot
        if ($request->filled('website')) {
            abort(
                403,
                'Solicitud inválida.'
            );
        }

        // Human delay
        $formTime = (int) $request->input('form_time');

        $difference = $formTime
            ? now()->timestamp - $formTime
            : null;

        if (
            (
                !$formTime ||
                ($difference !== null && $difference >= 0 && $difference < 3)
            )
        ) {

            abort(
                429,
                'Solicitud demasiado rápida.'
            );
        }

        $this->passwordResetService->sendResetLink(
            $request->validated('email')
        );

        return response()->json([
            'message' => 'Si existe una cuenta con ese correo, recibirás instrucciones para restablecer tu contraseña.',
        ]);
    }

    public function reset(
        ResetPasswordRequest $request
    ): JsonResponse {

        $this->passwordResetService->resetPassword(
            email: $request->validated('email'),
            token: $request->validated('token'),
            password: $request->validated('password'),
        );

        return response()->json([
            'message' =>
            'Tu contraseña fue actualizada correctamente.',
        ]);
    }
}
