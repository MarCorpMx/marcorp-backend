<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\ValidationException;

class PasswordResetService
{
    /**
     * Envía el enlace de recuperación de contraseña.
     */
    public function sendResetLink(string $email): void
    {
        Password::broker()->sendResetLink([
            'email' => $email,
        ]);
    }

    public function resetPassword(
        string $email,
        string $token,
        string $password
    ): void {

        $status = Password::broker()->reset(
            [
                'email' => $email,
                'password' => $password,
                'password_confirmation' => $password,
                'token' => $token,
            ],
            function (User $user, string $password) {

                $user->password = $password;

                $user->save();
            }
        );

        if ($status !== Password::PASSWORD_RESET) {

            throw ValidationException::withMessages([
                'email' => [
                    $this->getResetErrorMessage($status),
                ],
            ]);
        }
    }

    private function getResetErrorMessage(string $status): string
    {
        return match ($status) {

            Password::INVALID_TOKEN =>
            'El enlace de recuperación no es válido o ya expiró.',

            Password::INVALID_USER =>
            'No fue posible procesar la solicitud.',

            Password::RESET_THROTTLED =>
            'Espera unos momentos antes de volver a intentarlo.',

            default =>
            'No fue posible restablecer la contraseña.',
        };
    }
}
