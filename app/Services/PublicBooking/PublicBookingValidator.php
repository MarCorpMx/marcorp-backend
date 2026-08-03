<?php

namespace App\Services\PublicBooking;

use App\Models\Organization;
use App\Models\Branch;

class PublicBookingValidator
{
    public static function validate(
        Organization $organization,
        Branch $branch
    ): void {

        /*
        |--------------------------------------------------------------------------
        | Organization validation
        |--------------------------------------------------------------------------
        */
        if (
            $organization->status !== 'active'
            ||
            !$organization->onboarding_completed_at
        ) {
            abort(404);
        }

        /*
        |--------------------------------------------------------------------------
        | Branch validation
        |--------------------------------------------------------------------------
        */
        if (
            $branch->organization_id !== $organization->id
            ||
            !$branch->is_active
            ||
            $branch->locked_by_plan
        ) {
            abort(404);
        }
    }
}
