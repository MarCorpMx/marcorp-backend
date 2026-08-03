<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserSession;
use Laravel\Sanctum\NewAccessToken;
use Jenssegers\Agent\Agent;

class UserSessionService
{
    public function create(User $user): string
    {
        $newToken = $user->createToken('auth_token');

        $plainToken = $newToken->plainTextToken;

        $token = $newToken->accessToken;

        $agent = new Agent();

        UserSession::create([

            'user_id' => $user->id,

            'personal_access_token_id' => $token->id,

            'device' => [

                'platform' => $agent->platform(),

                'browser' => $agent->browser(),

                'device' => $agent->device(),

                'is_desktop' => $agent->isDesktop(),

                'is_mobile' => $agent->isMobile(),

            ],

            'location' => [

                'ip' => request()->ip(),

            ],

            'last_activity_at' => now(),

        ]);

        return $plainToken;
    }
}
