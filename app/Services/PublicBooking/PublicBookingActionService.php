<?php

namespace App\Services\PublicBooking;

use App\Models\Organization;
use App\Models\Branch;

use App\Services\AppointmentActionService;
use App\Services\AppointmentTokenService;

class PublicBookingActionService
{
    public function __construct(
        protected AppointmentActionService $appointmentActionService,
        protected AppointmentTokenService $appointmentTokenService,
        protected PublicBookingActionResponseService $responseService,
    ) {}

    public function handle(
        Organization $organization,
        Branch $branch,
        string $token,
        string $ip,
        ?string $userAgent = null
    ): array {

        $actionToken = $this->appointmentTokenService
            ->findByToken($token);

        if (!$actionToken) {
            return [
                'status' => 'invalid_token',
                'appointment' => null,
            ];
        }

        $appointment = $actionToken->appointment;

        if (
            $appointment->organization_id !== $organization->id
        ) {
            return [
                'status' => 'invalid_token',
                'appointment' => null,
            ];
        }

        if (
            $appointment->branch_id !== $branch->id
        ) {
            return [
                'status' => 'invalid_token',
                'appointment' => null,
            ];
        }

        $result = $this->appointmentActionService->handle(
            token: $token,
            ip: $ip,
            userAgent: $userAgent
        );

        return $this->responseService->build(
            $result['status'],
            $result['appointment']
        );
    }
}
