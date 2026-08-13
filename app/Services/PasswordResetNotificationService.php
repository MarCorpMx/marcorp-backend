<?php

namespace App\Services;

use App\Models\User;
use App\Services\NotificationService;

class PasswordResetNotificationService
{
    public function __construct(
        protected NotificationService $notificationService,
    ) {}

    public function send(User $user, string $token): void
    {
        $resetUrl = $this->buildResetUrl($user, $token);

        $this->notificationService->trigger(
            type: 'auth_password_reset',

            data: [
                'name' => $user->first_name,
                'reset_url' => $resetUrl,
            ],

            organization: null,
            branch: null,

            recipient: $user->email,
            recipientName: $user->first_name,

            userId: $user->id,
            origin: 'system',

            notifiable: $user,

            subsystemCode: null,

            applyNotificationRecipients: false,
        );
    }

    protected function buildResetUrl(
        User $user,
        string $token
    ): string {

        $urlResetPassword = config('services.rombi.front_app_url')
            . '/restablecer-contrasena'
            . '?token=' . urlencode($token)
            . '&email=' . urlencode($user->email);

        return $urlResetPassword;
    }
}
