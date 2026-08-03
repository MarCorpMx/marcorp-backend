<?php

namespace App\Http\Controllers\Api\PublicBooking;

use App\Http\Controllers\Controller;

use App\Models\Organization;
use App\Models\Branch;

use App\Services\PublicBooking\PublicBookingValidator;
use App\Services\PublicBooking\PublicBookingActionService;

use Illuminate\Http\Request;

class PublicBookingActionController extends Controller
{

    public function __construct(
        protected PublicBookingActionService $publicBookingActionService,
    ) {}

    public function handle(
        Request $request,
        Organization $organization,
        Branch $branch,
        string $token
    ) {

        PublicBookingValidator::validate(
            $organization,
            $branch
        );

        $result = $this->publicBookingActionService->handle(
            organization: $organization,
            branch: $branch,
            token: $token,
            ip: $request->ip(),
            userAgent: $request->userAgent()
        );

        return response()->json($result);
    }
}
