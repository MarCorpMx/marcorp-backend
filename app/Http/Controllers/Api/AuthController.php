<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;

use App\Models\User;
use App\Models\UserSession;
use App\Models\Organization;
use App\Models\OrganizationSubsystem;
use App\Models\OrganizationUser;
use App\Models\Role;
use App\Models\Plan;
use App\Models\OrganizationNotificationSetting;
use App\Models\Branch;
use App\Models\BranchUserAccess;
use App\Models\StaffMember;
use App\Models\BranchStaff;

use App\Services\SubsystemResolver;
use App\Services\FeatureService;
use App\Services\SubscriptionService;
use App\Services\AuthContextService;
use App\Services\NotificationService;
use App\Services\UserSessionService;

use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\UppercaseString;



class AuthController extends Controller
{

    public function __construct(
        protected SubsystemResolver $subsystemResolver,
        protected SubscriptionService $subscriptionService,
        protected AuthContextService $authContextService,
        protected NotificationService $notificationService,
        protected UserSessionService $userSessionService,
    ) {}


    public function register(RegisterRequest $request)
    {
        // Honeypot
        if ($request->filled('website')) {
            abort(
                403,
                'Solicitud inválida.'
            );
        }

        // Human delay
        $formTime = (int) $request->input('form_time');

        $difference = $formTime
            ? now()->timestamp - $formTime
            : null;

        if (
            (
                !$formTime ||
                ($difference !== null && $difference >= 0 && $difference < 3)
            )
        ) {

            abort(
                429,
                'Solicitud demasiado rápida.'
            );
        }

        if (config('app.rombi_demo_mode')) {
            throw ValidationException::withMessages([
                'registration' => [
                    'El registro de nuevas cuentas está deshabilitado en el entorno demo.'
                ],
            ]);
        }

        $subsystemCode = $request->subsystem;
        $subsystemId = $this->subsystemResolver->resolve($subsystemCode);

        if ($subsystemCode && !$subsystemId) {
            throw new \Exception("Subsystem '{$subsystemCode}' not found or inactive.");
        }


        return DB::transaction(function () use ($request, $subsystemCode, $subsystemId) {
            /*
            |--------------------------------------------------------------------------
            | Crear usuario
            |--------------------------------------------------------------------------
            */
            try {
                $user = User::create([
                    'email' => $request->email,
                    'username' => trim($request->email),
                    'first_name' => trim($request->first_name),
                    'name' => trim($request->first_name),
                    'password' => Hash::make(trim($request->password)),
                    'status' => 'active',
                    'email_verified' => false,

                    'accepted_terms' => true,
                    'accepted_terms_at' => now(),
                    'accepted_terms_ip' => $request->ip(),
                    'legal_version' => '2026-06',
                ]);
            } catch (\Illuminate\Database\QueryException $e) {

                if ($e->getCode() === '23000') {
                    return response()->json([
                        'message' => 'Este correo ya está registrado'
                    ], 422);
                }

                throw $e;
            }

            /*
            |--------------------------------------------------------------------------
            | Crear organización inicial (al crear la organización se crea la sucursal principal)
            |--------------------------------------------------------------------------
            */
            $basePrefix = (string) Str::upper(Str::substr($user->first_name, 0, 3) ?: 'ORG');
            //$referencePrefix = $basePrefix . $user->id;
            $referencePrefix = $basePrefix;

            // Normalizar los datos
            $firstName = trim(explode(' ', $user->first_name)[0]);
            $cleanName = Str::limit($firstName, 20, '');

            $organizationName = "Negocio de {$cleanName}";

            $slugBase = Str::slug($cleanName);
            //$organizationSlug = "org-{$user->id}-{$slugBase}";
            $organizationSlug = "org-{$user->id}";

            //$branchName = $organizationName;
            //$branchSlug = "{$organizationSlug}-principal";

            $timezone = $request->input('timezone', 'UTC');

            if (!in_array($timezone, timezone_identifiers_list())) {
                $timezone = 'UTC';
            }

            $organization = Organization::create([
                'created_by' => $user->id,
                'name' => $organizationName,
                'slug' => $organizationSlug,
                'email' => trim($user->email),
                'reference_prefix' => $referencePrefix,
                'owner_user_id' => $user->id,
                'status' => 'active',
                'timezone' => $timezone,
            ]);

            /*
            |--------------------------------------------------------------------------
            | Relacionar usuario como OWNER
            |--------------------------------------------------------------------------
            */
            OrganizationUser::create([
                'organization_id' => $organization->id,
                'user_id' => $user->id,
                'status' => 'active',
                'joined_at' => now(),
            ]);

            /*
            |--------------------------------------------------------------------------
            | Obtener plan FREE por subsistema
            |--------------------------------------------------------------------------
            */
            $freePlan = Plan::where('subsystem_id', $subsystemId)
                ->where('key', 'free')
                ->firstOrFail();

            $dates = $this->subscriptionService->getSubscriptionDates($freePlan);

            /*
            |--------------------------------------------------------------------------
            | Asignar subsistema a la organización
            |--------------------------------------------------------------------------
            */
            OrganizationSubsystem::create([
                'organization_id' => $organization->id,
                'subsystem_id' => $subsystemId,
                'plan_id' => $freePlan->id,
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
            $mainBranch = Branch::where('organization_id', $organization->id)
                ->where('is_primary', true)
                ->first();

            /*
            |--------------------------------------------------------------------------
            | Crear owner staff
            |--------------------------------------------------------------------------
            */
            $ownerStaff = StaffMember::firstOrCreate(
                [
                    'organization_id' => $organization->id,
                    'user_id' => $user->id,
                ],
                [
                    'name' => $user->name,
                    'email' => $user->email,
                    'is_active' => true,
                ]
            );

            // Crear branch_staff
            BranchStaff::firstOrCreate([
                'branch_id' => $mainBranch->id,
                'staff_member_id' => $ownerStaff->id,
            ]);

            $ownerRole = Role::where('key', 'owner')->firstOrFail();

            BranchUserAccess::updateOrCreate([
                'organization_id' => $organization->id,
                'user_id' => $user->id,
                'branch_id' => $mainBranch->id,
                'subsystem_id' => $subsystemId,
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
                ['organization_id' => $organization->id],
                [
                    'notification_to' => [trim($user->email)],
                    'notification_bcc' => [],
                    'auto_reply_enabled' => false,
                    'emergency_footer_enabled' => false,
                    'office_hours' => [
                        'start' => '09:00',
                        'end' => '18:00',
                        'timezone' => $organization->timezone,
                    ],
                ]
            );

            /*
            |--------------------------------------------------------------------------
            | Token (login automático)
            |--------------------------------------------------------------------------
            */
            //$token = $user->createToken('auth_token')->plainTextToken;
            $token = $this->userSessionService->create($user);

            $context = $this->authContextService->build($user);

            $verificationUrl = URL::temporarySignedRoute(
                'verification.verify',
                now()->addMinutes(60),
                [
                    'id' => $user->id,
                    'hash' => sha1($user->email),
                ]
            );

            // Enviar correo de confirmación de cuenta y notificación interna
            DB::afterCommit(function () use ($user, $organization, $subsystemCode, $verificationUrl) {

                // Correo para cliente
                $this->notificationService->trigger(
                    type: 'auth_welcome_user',
                    data: [
                        'name' => $user->first_name,
                        'email' => $user->email,
                        'verification_url' => $verificationUrl
                    ],
                    organization: $organization,
                    branch: null,
                    recipient: $user->email,
                    recipientName: $user->first_name,
                    notifiable: $user,
                    subsystemCode: $subsystemCode
                );

                // Correo(s) Interno(s)
                $now = now()->timezone('America/Mexico_City');

                foreach (config('mail.admin_addresses') as $adminEmail) {
                    $this->notificationService->trigger(
                        type: 'auth_user_registered_internal',
                        data: [
                            'name' => $user->first_name,
                            'email' => $user->email,
                            'date' => $now->format('d/m/Y'),
                            'time' => $now->format('H:i'),
                        ],
                        organization: null,
                        branch: null,
                        recipient: trim($adminEmail),
                        recipientName: 'Admin',
                        subsystemCode: $subsystemCode
                    );
                }
            });

            /*
            |--------------------------------------------------------------------------
            | Respuesta SaaS context-aware
            |--------------------------------------------------------------------------
            */
            return response()->json([
                'message' => 'Registro exitoso',
                'token' => $token,
                ...$context
            ], 201);
        });
    }


    /**
     * LOGIN
     */
    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required',
            'password' => 'required'
        ]);

        /*
        |--------------------------------------------------------------------------
        | Buscar usuario (email o username)
        |--------------------------------------------------------------------------
        */
        $user = User::where('email', $request->login)
            ->orWhere('username', $request->login)
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Credenciales incorrectas'
            ], 401);
        }

        /*
        |--------------------------------------------------------------------------
        | Validar acceso activo a organizaciones
        |--------------------------------------------------------------------------
        */
        $activeOrganizations = OrganizationUser::where('user_id', $user->id)
            ->where('status', 'active')
            ->count();

        if ($activeOrganizations === 0) {
            return response()->json([
                'message' => 'Tu acceso ha sido desactivado. Contacta al administrador.'
            ], 403);
        }

        // Tenmos que validar tambien branch_user_access.is_active

        /*
        |--------------------------------------------------------------------------
        | Revocar tokens anteriores (seguridad)
        |--------------------------------------------------------------------------
        */
        // TODO: Agregar opción configurable:
        // "Cerrar otras sesiones al iniciar sesión"
        // Por ahora permitimos múltiples sesiones.
        //$user->tokens()->delete();

        /*
        |--------------------------------------------------------------------------
        | Crear token
        |--------------------------------------------------------------------------
        */
        // Esta parte también revoka el token
        /*UserSession::where('user_id', $user->id)
            ->whereNull('revoked_at')
            ->update([
                'revoked_at' => now()
            ]);*/

        //$token = $user->createToken('auth_token')->plainTextToken;
        $token = $this->userSessionService->create($user);

        $context = $this->authContextService->build($user);

        /*
        |--------------------------------------------------------------------------
        | Respuesta final
        |--------------------------------------------------------------------------
        */
        return response()->json([
            'message' => 'Login exitoso',
            'token' => $token,
            ...$context
        ]);
    }

    /**
     * LOGOUT
     */
    public function logout(Request $request)
    {
        $token = $request->user()->currentAccessToken();

        if ($token) {

            UserSession::where(
                'personal_access_token_id',
                $token->id
            )->update([
                'revoked_at' => now(),
            ]);

            $token->delete();
        }

        return response()->json([
            'message' => 'Sesión cerrada correctamente.',
        ]);
    }
}
