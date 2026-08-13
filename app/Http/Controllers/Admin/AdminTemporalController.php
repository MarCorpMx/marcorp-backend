<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

use App\Models\Plan;
use App\Models\Organization;
use App\Models\OrganizationUser;
use App\Models\OrganizationSubsystem;
use App\Models\Branch;
use App\Models\StaffMember;
use App\Models\BranchStaff;
use App\Models\BranchUserAccess;
use App\Models\OrganizationNotificationSetting;
use App\Models\Role;
use App\Models\Subsystem;
use App\Models\UserSession;

use App\Models\User;
use App\Services\PlanEnforcementService;
use App\Services\FeatureService;
use Illuminate\Support\Facades\Log;

use App\Http\Controllers\Concerns\ResolvesOrganization;

use App\Services\SubscriptionService;

class AdminTemporalController extends Controller
{

    use ResolvesOrganization;

    public function __construct(
        protected SubscriptionService $subscriptionService,
        protected PlanEnforcementService $enforcer,
        protected FeatureService $featureService,
    ) {}

    public function show(Request $request)
    {
        $organization = $this->getOrganization($request);
        $subsystem = $request->attributes->get('subsystem');
        $user = $request->user();

        // Validamos la organización interna
        if (!$organization->is_internal) {
            return response()->json([
                'message' => 'Acceso denegado'
            ], 400);
        }

        // Validamos el usuario
        if (!$user->is_super_admin) {
            return response()->json([
                'message' => 'Acceso denegado'
            ], 400);
        }

        $search = trim($request->input('search', ''));

        $query = Organization::query()
            ->select([
                'id',
                'name',
                'slug',
                'status',
                'is_internal',
            ])
            ->orderByDesc('id');

        if ($search !== '') {

            $query->where(function ($q) use ($search) {

                // Buscar por ID
                if (ctype_digit($search)) {
                    $q->where('id', (int) $search);
                }

                // Buscar por nombre o slug
                $q->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        $organizations = $query
            ->paginate(20);

        return response()->json($organizations);
    }

    public function changePlan(Request $request)
    {

        $organization = $this->getOrganization($request);
        $user = $request->user();

        $data = $request->validate([

            'organization_id' => [
                'required',
                'integer',
                'exists:organizations,id',
            ],

            'plan' => [
                'required',
                Rule::in([
                    'free',
                    'basic',
                    'pro',
                    'premium',
                    'founder'
                ])
            ],

        ], [

            'organization_id.required' => 'Faltan datos.',
            'organization_id.integer' => 'Datos no válidos.',
            'organization_id.exists' => 'Datos no válidos.',

            'plan.required' => 'Faltan datos.',
            'plan.in' => 'Datos no válidos.',

        ]);

        // Validamos la organizacion
        if (!$organization->is_internal) {

            return response()->json([
                'message' => 'Acceso denegado'
            ], 400);
        }

        // Validamos el usuario
        if (!$user->is_super_admin) {

            return response()->json([
                'message' => 'Acceso denegado'
            ], 400);
        }

        /*
        |--------------------------------------------------------------------------
        | Organización objetivo
        |--------------------------------------------------------------------------
        */

        $targetOrganization = Organization::find($data['organization_id']);

        if (!$targetOrganization) {

            return response()->json([
                'message' => 'Organización no encontrada.'
            ], 404);
        }

        /*
        |--------------------------------------------------------------------------
        | Obtener subsystem
        |--------------------------------------------------------------------------
        */

        $subsystem = Subsystem::where('key', 'citas')->first();

        if (!$subsystem) {

            return response()->json([
                'message' => 'El subsystem citas no existe.'
            ], 404);
        }

        /*
        |--------------------------------------------------------------------------
        | Obtener plan
        |--------------------------------------------------------------------------
        */

        $plan = Plan::where('key', $data['plan'])
            ->where('subsystem_id', $subsystem->id)
            ->first();

        if (!$plan) {

            return response()->json([
                'message' => 'El plan no existe para este subsystem.'
            ], 404);
        }

        /*
        |--------------------------------------------------------------------------
        | Cambiar plan
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use (
            $targetOrganization,
            $subsystem,
            $plan
        ) {

            $updated = $targetOrganization->subsystems()
                ->updateExistingPivot($subsystem->id, [

                    'plan_id' => $plan->id,
                    'status' => 'active',
                    'is_paid' => true,
                    'started_at' => now(),
                    'cancelled_at' => null,

                ]);

            if (!$updated) {

                throw new \RuntimeException(
                    'La organización no tiene configurado el subsystem seleccionado.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Limpiar cache de features
            |--------------------------------------------------------------------------
            */

            $this->featureService->clearCache();

            /*
            |--------------------------------------------------------------------------
            | Enforcement
            |--------------------------------------------------------------------------
            */

            $this->enforcer->enforce($targetOrganization);
        });

        /*
        |--------------------------------------------------------------------------
        | Cerrar sesiones
        |--------------------------------------------------------------------------
        */

        $this->revokeOrganizationSessions(
            $targetOrganization,
            $user
        );

        return response()->json([

            'message' => "Plan actualizado a {$plan->name}. Las sesiones activas fueron cerradas.",

            'organization' => [
                'id' => $targetOrganization->id,
                'name' => $targetOrganization->name,
                'slug' => $targetOrganization->slug,
                'plan' => $plan->key,
            ],

        ], 200);
    }

    public function createDemo(Request $request)
    {

        $organization = $this->getOrganization($request);
        $branch = $request->attributes->get('branch');
        $subsystem = $request->attributes->get('subsystem');
        $user = $request->user();


        $data = $request->validate([

            'plan' => [
                'required',
                Rule::in([
                    'free',
                    'basic',
                    'pro',
                    'premium',
                    'founder'
                ])
            ],

        ], [
            'plan.required' => 'Faltan datos.',
            'plan.in' => 'Datos no válidos.',

        ]);


        // Validamos la organizacion
        if (!$organization->is_internal) {

            return response()->json([
                'message' => 'Acceso denegado'
            ], 400);
        }

        // Validamos el usuario
        if (!$user->is_super_admin) {

            return response()->json([
                'message' => 'Acceso denegado'
            ], 400);
        }

        $plan = $data['plan'];
        $mailOmi = 'omar.marcorp@gmail.com';

        return DB::transaction(function () use ($user, $organization, $subsystem, $plan, $mailOmi) {

            /*
            |--------------------------------------------------------------------------
            | Crear organización inicial (al crear la organización se crea la sucursal principal)
            |--------------------------------------------------------------------------
            */
            $basePrefix = (string) Str::upper(Str::substr($user->first_name, 0, 3) ?: 'ORG');
            $referencePrefix = $basePrefix;

            // Normalizar los datos
            $firstName = trim(explode(' ', $user->first_name)[0]);
            $cleanName = Str::limit($firstName, 20, '');

            $organizationName = "Negocio de {$cleanName}";

            $timezone = $organization->timezone;

            if (!in_array($timezone, timezone_identifiers_list())) {
                $timezone = 'UTC';
            }

            $orgDemo = Organization::create([
                'created_by' => $user->id,
                'name' => $organizationName,
                'slug' => 'temp',
                //'email' => trim($user->email),
                'email' => $mailOmi,
                'reference_prefix' => $referencePrefix,
                'owner_user_id' => $user->id,
                'status' => 'active',
                'timezone' => $timezone,

                'onboarding_step' => 'business_setup',
            ]);

            $orgDemo->update([
                'slug' => "orgDemo-{$orgDemo->id}",
            ]);

            /*
            |--------------------------------------------------------------------------
            | Relacionar usuario como OWNER
            |--------------------------------------------------------------------------
            */
            OrganizationUser::create([
                'organization_id' => $orgDemo->id,
                'user_id' => $user->id,
                'status' => 'active',
                'joined_at' => now(),
            ]);

            /*
            |--------------------------------------------------------------------------
            | Obtener los datos del plan seleccionado
            |--------------------------------------------------------------------------
            */

            $assignPlan = Plan::where('subsystem_id', $subsystem->id)
                ->where('key', $plan)
                ->firstOrFail();

            $dates = $this->subscriptionService->getSubscriptionDates($assignPlan);

            /*
            |--------------------------------------------------------------------------
            | Asignar subsistema a la organización
            |--------------------------------------------------------------------------
            */
            OrganizationSubsystem::create([
                'organization_id' => $orgDemo->id,
                'subsystem_id' => $subsystem->id,
                'plan_id' => $assignPlan->id,
                'status' => 'active',
                'started_at'  => $dates['started_at'],
                'renews_at'   => $dates['renews_at'],
                'expires_at'  => $dates['expires_at'],
                'is_paid' => false,
            ]);

            /*
            |--------------------------------------------------------------------------
            | Asignar acceso a sucursal
            |--------------------------------------------------------------------------
            */
            $mainBranch = Branch::where('organization_id', $orgDemo->id)
                ->where('is_primary', true)
                ->first();

            if (!$mainBranch) {
                throw new \Exception('No fue posible crear la sucursal principal.');
            }

            /*
            |--------------------------------------------------------------------------
            | Crear owner staff
            |--------------------------------------------------------------------------
            */
            $ownerStaff = StaffMember::firstOrCreate(
                [
                    'organization_id' => $orgDemo->id,
                    'user_id' => $user->id,
                ],
                [
                    'name' => $user->name,
                    //'email' => $user->email,
                    'email' => $mailOmi,
                    'is_active' => true,
                ]
            );

            /*
            |--------------------------------------------------------------------------
            | Crear branch_staff
            |--------------------------------------------------------------------------
            */
            BranchStaff::firstOrCreate([
                'branch_id' => $mainBranch->id,
                'staff_member_id' => $ownerStaff->id,
            ]);

            /*
            |--------------------------------------------------------------------------
            | Asignar permisos de acceso al branch
            |--------------------------------------------------------------------------
            */

            $ownerRole = Role::where('key', 'owner')->firstOrFail();

            BranchUserAccess::updateOrCreate([
                'organization_id' => $orgDemo->id,
                'user_id' => $user->id,
                'branch_id' => $mainBranch->id,
                'subsystem_id' => $subsystem->id,
                'role_id' => $ownerRole->id,
            ], [
                'staff_member_id' => $ownerStaff->id,
                'is_active' => true,
            ]);

            /*
            |--------------------------------------------------------------------------
            | Configuración base (email / notificaciones)
            |--------------------------------------------------------------------------
            */
            OrganizationNotificationSetting::updateOrCreate(
                ['organization_id' => $orgDemo->id],
                [
                    //'notification_to' => [trim($user->email)],
                    'notification_to' => [trim($mailOmi)],
                    'notification_bcc' => [],
                    'auto_reply_enabled' => false,
                    'emergency_footer_enabled' => false,
                    'office_hours' => [
                        'start' => '09:00',
                        'end' => '18:00',
                        'timezone' => $orgDemo->timezone,
                    ],
                ]
            );

            /*
            |--------------------------------------------------------------------------
            | Respuesta SaaS context-aware
            |--------------------------------------------------------------------------
            */
            return response()->json([
                'message' => 'Organización demo creada correctamente.',
                'organization' => [
                    'id' => $orgDemo->id,
                    'name' => $orgDemo->name,
                    'slug' => $orgDemo->slug,
                    'plan' => $assignPlan->key,
                ],
            ], 201);
        });
    }

    // METODOS PRIVADOS
    private function revokeOrganizationSessions(
        Organization $organization,
        User $currentUser
    ): void {

        $userIds = $organization->users()
            ->pluck('users.id');

        if ($userIds->isEmpty()) {
            return;
        }

        $sessions = UserSession::whereIn('user_id', $userIds)
            ->whereNull('revoked_at')
            ->get();

        $currentTokenId = $currentUser->currentAccessToken()?->id;

        foreach ($sessions as $session) {

            /*
        |--------------------------------------------------------------------------
        | No cerrar la sesión desde donde estamos administrando
        |--------------------------------------------------------------------------
        */

            if (
                $currentTokenId &&
                $session->personal_access_token_id === $currentTokenId
            ) {
                continue;
            }

            $session->token()?->delete();

            $session->update([
                'revoked_at' => now(),
            ]);
        }
    }
}
