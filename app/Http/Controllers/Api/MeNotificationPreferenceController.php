<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use App\Services\OrganizationNotificationPreferenceService;

class MeNotificationPreferenceController extends Controller
{

    public function __construct(
        protected OrganizationNotificationPreferenceService $notificationPreferenceService,
    ) {}

    public function index(Request $request)
    {
        $organization = $request->attributes->get('organization');

        $preferences = $this->notificationPreferenceService->list(
            organization: $organization
        );

        return response()->json([
            'data' => $preferences,
        ]);
    }

    public function update(
        Request $request,
        string $type,
        string $channel
    ) {

        $organization = $request->attributes->get('organization');

        dd('vamos con el update');
    }
}
