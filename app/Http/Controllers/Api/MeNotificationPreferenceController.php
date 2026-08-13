<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\OrganizationNotificationPreferenceService;
use Illuminate\Http\Request;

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

        $validated = $request->validate([
            'recipient_type' => ['required', 'string', 'in:client,admin',],
            'is_enabled' => ['required', 'boolean',],
        ]);

        $preference =
            $this->notificationPreferenceService->update(
                organization: $organization,
                type: $type,
                channel: $channel,
                recipientType: $validated['recipient_type'],
                isEnabled: $validated['is_enabled'],
            );

        return response()->json([
            'message' => 'Preferencia actualizada correctamente.',
            'data' => $preference,
        ]);
    }
}
