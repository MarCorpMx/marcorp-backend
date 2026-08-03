<?php

namespace App\Http\Controllers\Api\PublicBooking;

use App\Models\Organization;
use App\Models\Branch;
use App\Models\Appointment;

use App\Services\AppointmentService;
use App\Services\PublicBooking\PublicBookingValidator;
use App\Services\PublicBooking\PublicBookingManageResponseService;

use App\Http\Requests\PublicBooking\PublicCancelAppointmentRequest;
use App\Http\Requests\PublicBooking\PublicRescheduleAppointmentRequest;

use App\Helpers\AvailabilityErrorHelper;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

class PublicBookingManageController extends Controller
{

    public function __construct(
        protected PublicBookingManageResponseService $responseService,
        protected AppointmentService $appointmentService,
    ) {}

    /*
    |--------------------------------------------------------------------------
    | Consultar
    |--------------------------------------------------------------------------
    */
    public function show(
        Request $request,
        Organization $organization,
        Branch $branch,
        string $referenceCode
    ) {

        PublicBookingValidator::validate(
            $organization,
            $branch
        );

        $referenceCode = strtoupper(trim($referenceCode));

        if ($referenceCode === '') {

            return response()->json([
                'status' => 'not_found'
            ]);
        }


        // Buscamos la cita
        $appointment = $branch
            ->appointments()
            ->with([
                'client',
                'branchServiceVariant.branchService',
                'staff'
            ])
            ->where('organization_id', $organization->id)
            ->where('branch_id', $branch->id)
            ->where('reference_code', $referenceCode)
            ->first();

        if (!$appointment) {

            return response()->json([
                'status' => 'not_found'
            ]);
        }

        return response()->json(
            $this->responseService->build($appointment)
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Cancelar
    |--------------------------------------------------------------------------
    */
    public function cancel(
        PublicCancelAppointmentRequest $request,
        Organization $organization,
        Branch $branch,
        string $referenceCode
    ) {

        PublicBookingValidator::validate(
            $organization,
            $branch
        );

        $referenceCode = strtoupper(trim($referenceCode));

        // Buscamos la cita
        $appointment = Appointment::query()

            ->where('reference_code', $referenceCode)

            ->where('organization_id', $organization->id)

            ->where('branch_id', $branch->id)

            ->first();

        if (!$appointment) {

            return response()->json([

                'status' => 'not_found'

            ], 404);
        }

        if (!$appointment->canBeCancelled()) {

            return response()->json([

                'status' => 'error',

                'message' => 'Esta cita ya no puede cancelarse.'

            ], 422);
        }

        $this->appointmentService->cancel(
            appointment: $appointment,
            data: [
                'reason' => $request->reason,
                'note'   => $request->note,
            ],
            source: 'client'
        );

        return response()->json([

            'status' => 'success',

            'message' => 'La cita fue cancelada correctamente.',

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Reagendar
    |--------------------------------------------------------------------------
    */
    public function reschedule(
        PublicRescheduleAppointmentRequest $request,
        Organization $organization,
        Branch $branch,
        string $referenceCode
    ) {

        PublicBookingValidator::validate(
            $organization,
            $branch
        );

        $referenceCode = strtoupper(trim($referenceCode));

        // Buscamos la cita
        $appointment = Appointment::query()

            ->where('reference_code', $referenceCode)

            ->where('organization_id', $organization->id)

            ->where('branch_id', $branch->id)

            ->first();

        if (!$appointment) {

            return response()->json([

                'status' => 'not_found'

            ], 404);
        }

        if (!$appointment->canBeRescheduled()) {

            return response()->json([

                'status' => 'error',

                'message' => 'Esta cita ya no puede reagendarse'

            ], 422);
        }


        try {

            $this->appointmentService->reschedule(

                appointment: $appointment,

                data: [

                    'booking_date' => $request->booking_date,

                    'booking_time' => $request->booking_time,

                    'reason' => $request->reason,

                    'note' => $request->note,

                ],

                source: 'client'

            );
        } catch (\Exception $e) {

            $availabilityCodes = [

                'appointment_conflict',

                'manual_block_conflict',

                'recurring_block_conflict',

                'outside_working_hours',

                'non_working_day',

                'no_schedule',

                'multi_day_not_allowed',

            ];

            if (in_array($e->getMessage(), $availabilityCodes, true)) {

                AvailabilityErrorHelper::throw(
                    $e->getMessage()
                );
            }

            throw $e;
        }


        return response()->json([

            'status' => 'success',

            'message' => 'La cita fue reagendada correctamente.'

        ]);
    }
}
