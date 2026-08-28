<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\ResolvesOrganization;
use App\Http\Resources\AppointmentResource;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

use App\Models\Appointment;
use App\Models\BranchUserAccess;
use App\Models\BranchStaff;
use App\Models\BranchServiceVariant;
use App\Models\BranchServiceVariantStaff;
use App\Models\StaffMember;
use App\Models\Client;

use App\Http\Requests\StoreAppointmentRequest;

use App\Services\AppointmentService;
use App\Services\SubsystemResolver;
use App\Services\FeatureService;
use App\Services\AppointmentValidationService;
use App\Services\AppointmentLimitService;

use App\Services\Organization\OrganizationPlanService;

use Carbon\Carbon;

use App\Helpers\AvailabilityErrorHelper;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


class AppointmentController extends Controller
{

    use ResolvesOrganization;

    public function __construct(
        protected AppointmentService $appointmentService,
        protected SubsystemResolver $subsystemResolver,
        protected FeatureService $featureService,
        protected AppointmentValidationService $validationService,
        protected AppointmentLimitService $appointmentLimitService,
        protected OrganizationPlanService $planService,

    ) {}

    /*
    |--------------------------------------------------------------------------
    | Listar citas (con filtro opcional por fecha)
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        /*
        |----------------------------------------------------------------------
        | CONTEXTO SaaS
        |----------------------------------------------------------------------
        */
        $organization = $this->getOrganization($request);
        $branch = $request->attributes->get('branch');
        $user = $request->user();

        /*
        |----------------------------------------------------------------------
        | SUBSYSTEM
        |----------------------------------------------------------------------
        */
        $subsystemCode = 'citas';

        $subsystemId = $this->subsystemResolver->resolve($subsystemCode);

        if (!$subsystemId) {
            abort(500, "Subsystem '{$subsystemCode}' no encontrado.");
        }

        /*
        |----------------------------------------------------------------------
        | ACCESSO DEL USUARIO EN ESTA SUCURSAL
        |----------------------------------------------------------------------
        */
        $access = BranchUserAccess::query()
            ->active()
            ->where('organization_id', $organization->id)
            ->where('branch_id', $branch->id)
            ->where('user_id', $user->id)
            ->where('subsystem_id', $subsystemId)
            ->with('role')
            ->first();

        if (!$access) {
            abort(403, 'No tienes acceso a este módulo.');
        }

        $role = $access->role?->key;

        /*
        |----------------------------------------------------------------------
        | QUERY BASE
        |----------------------------------------------------------------------
        */
        $query = Appointment::query()
            ->where('organization_id', $organization->id)
            ->where('branch_id', $branch->id)
            ->with([
                'client',
                'pet',
                'staff',
                'serviceVariant.service',
                'appointmentNotes.user'
            ]);

        /*
        |----------------------------------------------------------------------
        | FILTRO POR ROL
        |----------------------------------------------------------------------
        */
        if ($role === 'staff') {

            /*
            |--------------------------------------------------------------
            | STAFF SOLO VE SUS CITAS
            |--------------------------------------------------------------
            */
            if (!$access->staff_member_id) {
                abort(403, 'Tu usuario no tiene staff asignado.');
            }

            $query->where(
                'staff_member_id',
                $access->staff_member_id
            );
        } else {

            /*
            |--------------------------------------------------------------
            | OWNER / ADMIN / RECEPTIONIST
            |--------------------------------------------------------------
            */
            if ($request->filled('staff_member_id')) {

                $staffExists = StaffMember::query()
                    ->where('organization_id', $organization->id)
                    ->where('id', $request->staff_member_id)
                    ->whereHas('branches', function ($q) use ($branch) {
                        $q->where('branches.id', $branch->id);
                    })
                    ->exists();

                if (!$staffExists) {
                    abort(403, 'Profesional no válido para esta sucursal.');
                }

                $query->where(
                    'staff_member_id',
                    $request->staff_member_id
                );
            }
        }



        /*
        |----------------------------------------------------------------------
        | FILTRO POR RANGO (FULLCALENDAR)
        |----------------------------------------------------------------------
        */
        if ($request->filled('start') && $request->filled('end')) {

            //Log::info('rango en fullcalendar', ['inicio' => $request->start, 'fin' => $request->end]);


            $query->where(function ($q) use ($request) {

                $q->whereBetween('start_datetime', [
                    $request->start,
                    $request->end
                ])
                    ->orWhereBetween('end_datetime', [
                        $request->start,
                        $request->end
                    ]);
            });
        }

        /*
        |----------------------------------------------------------------------
        | FILTRO POR DÍA
        |----------------------------------------------------------------------
        */ elseif ($request->filled('date')) {

            $timezone = $branch->timezone;

            $startOfDay = Carbon::createFromFormat(
                'Y-m-d',
                $request->date,
                $timezone
            )->startOfDay();

            $endOfDay = $startOfDay->copy()->addDay();

            $query->where('start_datetime', '>=', $startOfDay->utc())
                ->where('start_datetime', '<', $endOfDay->utc());
        }



        /*
        |----------------------------------------------------------------------
        | ORDEN
        |----------------------------------------------------------------------
        */
        $appointments = $query
            ->orderBy('start_datetime')
            ->get();

        /*
        |----------------------------------------------------------------------
        | RESPONSE
        |----------------------------------------------------------------------
        */
        return AppointmentResource::collection($appointments);
    }

    /*
    |--------------------------------------------------------------------------
    | Crear cita
    |--------------------------------------------------------------------------
    */
    public function store(StoreAppointmentRequest $request)
    {

        $organization = $this->getOrganization($request);
        $branch = $request->attributes->get('branch');
        $subsystem = $request->attributes->get('subsystem');

        $user = $request->user();

        $plan = $this->planService
            ->getPlan(
                $organization,
                'citas'
            );


        /*
        |--------------------------------------------------------------------------
        | Validamos permisos de acceso
        |--------------------------------------------------------------------------
        */
        if (!$this->featureService->can($organization, $user->id, 'citas.agenda')) {
            abort(403, 'No tienes acceso a esta funcionalidad');
        }

        /*
        |------------------------------------------------------------------
        | Validar límite de citas (mensualmente)
        |------------------------------------------------------------------
        */
        $limit = $this->featureService->limit(
            $organization,
            $user->id,
            'citas.agenda'
        );

        $this->appointmentLimitService
            ->validateLimitCanCreate(
                $organization,
                $limit
            );


        // Validaciones de payload
        $validated = $request->validated();


        /*
        |--------------------------------------------------------------------------
        | Validar citas recurrentes según el plan
        |--------------------------------------------------------------------------
        */
        if (
            !empty($validated['recurring'])
            && $plan->key === 'free'
        ) {
            abort(
                422,
                'Las citas recurrentes no están disponibles en el plan Free.'
            );
        }

        // Validaciones cliente - staff - variant - canProvideVariant
        $resultCreate = $this->validationService
            ->validateAdminCreate(
                $organization,
                $branch,
                $validated
            );


        $appointment = $this->appointmentService->createAppointment(
            data: $validated,
            organization: $organization,
            //client: $resultCreate['client'],
            //pet: $resultCreate['pet'],
            staff: $resultCreate['staff'],
            variant: $resultCreate['variant'],
            options: [
                'status' => 'confirmed',
                'source' => 'admin_panel',
                'with_tokens' => false, // admin no necesita tokens
                'user_id' => $request->user()->id,
                'origin' => 'admin_panel',
                'note' => $validated['notes'] ?? null,
                'send_notifications' => true,
                //notify_client' => true,
                'notify_client' => $validated['notification_email_client'] ?? true,
                'notify_internal' => false,
            ]
        );


        return new AppointmentResource(
            $appointment->load([
                'client',
                'staff',
                'serviceVariant.service'
            ])
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Confirmar cita
    |--------------------------------------------------------------------------
    */
    public function confirm(Request $request, Appointment $appointment)
    {

        $appointment = $this->resolveAppointment(
            $request,
            $appointment
        );

        $data = $this->validateCommonActionData(
            $request
        );

        $data['user_id'] = $request->user()->id;

        $data['reason'] = $data['note'] ?? null;

        $appointment = $this->appointmentService->confirm(
            appointment: $appointment,
            data: $data,
            source: 'admin',
            sendNotifications: $data['notification_email_client'] ?? true
        );

        return response()->json([
            'message' => 'Cita confirmada correctamente.',
            'appointment' => $appointment->fresh([
                'client',
                'staffMember',
                'branch',
                'branchServiceVariant',
            ]),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Cancelar cita
    |--------------------------------------------------------------------------
    */
    public function cancel(Request $request, Appointment $appointment)
    {

        $appointment = $this->resolveAppointment(
            $request,
            $appointment
        );

        $data = $this->validateCommonActionData(
            $request
        );

        $data = array_merge(
            $data,
            $request->validate(
                [
                    'note' => [
                        'required',
                        'string',
                        'max:1000',
                    ],
                ],
                [
                    'note.required' => 'Indica el motivo de la cancelación.',
                    'note.string'   => 'El motivo de la cancelación debe ser texto válido.',
                    'note.max'      => 'El motivo de la cancelación no puede superar los 1000 caracteres.',
                ]
            )
        );

        $data['reason'] = $data['note'] ?? null;

        $data['user_id'] = $request->user()->id;

        $appointment = $this->appointmentService->cancel(
            appointment: $appointment,
            data: $data,
            source: 'admin',
            sendNotifications: $data['notification_email_client'] ?? true
        );

        return response()->json([
            'message' => 'Cita cancelada correctamente.',
            'appointment' => $appointment->fresh(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Reagendar cita
    |--------------------------------------------------------------------------
    */
    public function reschedule(Request $request, Appointment $appointment)
    {

        $appointment = $this->resolveAppointment(
            $request,
            $appointment
        );

        $data = $this->validateCommonActionData(
            $request
        );

        $data = array_merge(
            $data,
            $request->validate(
                [
                    'start_datetime_local' => [
                        'required',
                        'date',
                    ],

                    'reason' => [
                        'required',
                        'string',
                        'max:1000',
                    ],
                ],
                [
                    'start_datetime_local.required' =>
                    'Selecciona la nueva fecha y horario.',

                    'start_datetime_local.date' =>
                    'La nueva fecha y horario no son válidos.',

                    'reason.required' =>
                    'Indica el motivo del cambio.',

                    'reason.string' =>
                    'El motivo del cambio no es válido.',

                    'reason.max' =>
                    'El motivo del cambio es demasiado largo.',
                ]
            )
        );

        $localDateTime = Carbon::parse(
            $data['start_datetime_local']
        );

        try {
            $appointment = $this->appointmentService->reschedule(
                appointment: $appointment,

                data: [

                    'booking_date' => $localDateTime->format('Y-m-d'),

                    // IMPORTANTE:
                    // buildLocalDatetime() agrega :00 internamente,
                    // por eso aquí mandamos H:i y NO H:i:s.
                    'booking_time' => $localDateTime->format('H:i'),

                    'reason' => $data['reason'],
                    'user_id' => $request->user()?->id,
                ],

                source: 'admin',

                sendNotifications: $data['notification_email_client'] ?? true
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
            'message' => 'La cita fue reagendada correctamente.',
            'appointment' => $appointment->fresh(),
        ]);
    }

    public function complete(Request $request, Appointment $appointment)
    {

        $appointment = $this->resolveAppointment(
            $request,
            $appointment
        );

        $data = $this->validateCommonActionData(
            $request
        );

        $data = array_merge(
            $data,
            $request->validate(
                [

                    'final_price' => [
                        'required',
                        'numeric',
                        'min:0',
                        'max:999999.99',
                    ],

                    'tip_amount' => [
                        'nullable',
                        'numeric',
                        'min:0',
                        'max:999999.99',
                    ],

                    'amount_paid' => [
                        'required',
                        'numeric',
                        'min:0',
                        'max:999999.99',
                    ],

                    'payment_method' => [
                        'nullable',
                        'string',
                        'max:50',
                    ],

                    'payment_status' => [
                        'required',
                        'in:pending,partial,paid',
                    ],

                    'note' => [
                        'nullable',
                        'string',
                        'max:5000',
                    ],

                ],
                [

                    'final_price.required' =>
                    'Indica el costo final del servicio.',

                    'final_price.numeric' =>
                    'El costo final no es válido.',

                    'final_price.min' =>
                    'El costo final no puede ser negativo.',

                    'tip_amount.numeric' =>
                    'La propina no es válida.',

                    'amount_paid.required' =>
                    'Indica cuánto se recibió.',

                    'amount_paid.numeric' =>
                    'El importe recibido no es válido.',

                    'amount_paid.min' =>
                    'El importe recibido no puede ser negativo.',

                    'payment_status.required' =>
                    'Indica el estado del pago.',

                    'payment_status.in' =>
                    'El estado del pago no es válido.',

                    'note.string' =>
                    'La nota no es válida.',

                ]
            )
        );

        $appointment = $this->appointmentService->complete(
            appointment: $appointment,

            data: [
                'final_price' => $data['final_price'],
                'tip_amount' => $data['tip_amount'] ?? 0,
                'amount_paid' => $data['amount_paid'],
                'payment_method' => $data['payment_method'] ?? null,
                'payment_status' => $data['payment_status'],
                'note' => $data['note'] ?? null,
                'user_id' => $request->user()?->id,
            ]
        );

        return response()->json([
            'message' => 'La cita fue completada correctamente.',
            'appointment' => $appointment->fresh(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | No asistió
    |--------------------------------------------------------------------------
    */
    public function noShow(Request $request, Appointment $appointment)
    {

        $appointment = $this->resolveAppointment(
            $request,
            $appointment
        );

        $data = $this->validateCommonActionData(
            $request
        );

        $data['user_id'] = $request->user()->id;

        $data = array_merge(
            $data,
            $request->validate(
                [
                    'note' => [
                        'nullable',
                        'string',
                        'max:1000',
                    ],
                ],
                [
                    'note.string' =>
                    'La nota de inasistencia no es válida.',

                    'note.max' =>
                    'La nota de inasistencia es demasiado larga.',
                ]
            )
        );

        $appointment = $this->appointmentService->noShow(
            appointment: $appointment,
            data: $data
        );

        return response()->json([
            'message' => 'La cita fue marcada como inasistencia.',
            'appointment' => $appointment->fresh(),
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Resolver cita dentro del contexto actual
    |--------------------------------------------------------------------------
    */

    private function resolveAppointment(
        Request $request,
        Appointment $appointment
    ): Appointment {

        $organization = $this->getOrganization($request);

        $branch = $request->attributes->get('branch');

        /*
        |--------------------------------------------------------------------------
        | Validar organización
        |--------------------------------------------------------------------------
        */

        if ($appointment->organization_id !== $organization->id) {
            abort(404, 'Cita no encontrada.');
        }

        /*
        |--------------------------------------------------------------------------
        | Validar sucursal
        |--------------------------------------------------------------------------
        */

        if (
            !$branch ||
            $appointment->branch_id !== $branch->id
        ) {
            abort(404, 'Cita no encontrada.');
        }

        return $appointment;
    }

    /*
    |--------------------------------------------------------------------------
    | Validación común de acciones
    |--------------------------------------------------------------------------
    */
    private function validateCommonActionData(
        Request $request
    ): array {

        return $request->validate([
            'note' => [
                'nullable',
                'string',
            ],

            'notification_email_client' => [
                'nullable',
                'boolean',
            ],
        ]);
    }
}
