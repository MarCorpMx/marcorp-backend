<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\OnboardingController;
use App\Http\Controllers\Api\PasswordResetController;

use App\Http\Controllers\Api\OrganizationController;

use App\Http\Controllers\Api\MeNotificationPreferenceController;
use App\Http\Controllers\Api\MeReportController;

use App\Http\Controllers\Api\MeController; // rombi falta verificar funciones
use App\Http\Controllers\Api\BranchController;

use App\Http\Controllers\Api\DashboardController;

use App\Http\Controllers\Api\AppointmentController;

use App\Http\Controllers\Api\ContactMessageController;
use App\Http\Controllers\Api\ServiceController;

use App\Http\Controllers\Api\StaffMemberController;
use App\Http\Controllers\Api\StaffMemberAgendaController;
use App\Http\Controllers\Api\StaffMemberNonWorkingDayController;
use App\Http\Controllers\Api\StaffMemberScheduleController;

use App\Http\Controllers\Api\TeamController;
use App\Http\Controllers\Api\ClientController;

use App\Http\Controllers\Api\NotificationController;

use App\Http\Controllers\Api\ScheduleSettingController; // Verificar uso

// Rutas para Booking publico
use App\Http\Controllers\Api\PublicBooking\PublicBookingEntryController;
use App\Http\Controllers\Api\PublicBooking\PublicBookingServicesController;
use App\Http\Controllers\Api\PublicBooking\PublicBookingAvailabilityController;
use App\Http\Controllers\Api\PublicBooking\PublicBookingTimeslotController;
use App\Http\Controllers\Api\PublicBooking\PublicBookingController;
use App\Http\Controllers\Api\PublicBooking\PublicBookingActionController;
use App\Http\Controllers\Api\PublicBooking\PublicBookingManageController;

// Rutas para Account
use App\Http\Controllers\Api\MeProfileController;
use App\Http\Controllers\Api\MeSecurityController;
use App\Http\Controllers\Api\MeUsageController;
use App\Http\Controllers\Api\MeSupportController;

// Rutas temporales de administración
use App\Http\Controllers\Admin\AdminTemporalController;


// Publicos
use App\Http\Controllers\Api\Public\PublicPlansController;

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// IA's
use App\Http\Controllers\Api\Agents\MargaretController;

/*
|--------------------------------------------------------------------------
| TEST
|--------------------------------------------------------------------------
*/

Route::get('/ping', function () {
    return response()->json([
        'message' => 'Marcorp_core API is running',
        'version' => app()->version()
    ]);
});

/*
|--------------------------------------------------------------------------
| LISTA DE SISTEMAS ACTIVOS
|--------------------------------------------------------------------------
*/
Route::get('/subsystems', [\App\Http\Controllers\Api\SubsystemController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Mensajes de Contacto y Planes (despues cambiar a "public")
|--------------------------------------------------------------------------
*/
Route::prefix('v1')->group(function () {

    Route::post('/contact-messages', [ContactMessageController::class, 'store'])
        ->name('api.contact-messages.store')
        ->middleware('throttle:3,1'); // 3 mensajes por minuto

    Route::post('/margaret', [MargaretController::class, 'store'])
        ->name('api.margaret.store')
        ->middleware('throttle:10,1');
});

/*
|--------------------------------------------------------------------------
| Mindfulness - GEMINI
|--------------------------------------------------------------------------
*/
Route::post('/mindfulness', \App\Http\Controllers\Api\MindfulnessController::class);


/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
/*Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/user', function (Request $request) {
            return $request->user();
        });
    });
});*/

Route::prefix('auth')->group(function () {

    // Registro
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1'); // 5 intentos por minuto

    // Login (IMPORTANTE proteger)
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1');

    // Reenvío de verificación (PÚBLICO)
    Route::post('/resend-verification', [OnboardingController::class, 'resendPublic'])
        ->middleware('throttle:3,1'); // más agresivo

    // Recuperación de contraseña
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])
        ->middleware('throttle:5,1');

    // Restablecimiento de contraseña
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])
        ->middleware('throttle:5,1');

    // Autenticados
    Route::middleware('auth:sanctum')->group(function () {

        Route::post('/logout', [AuthController::class, 'logout']);

        Route::get('/user', function (Request $request) {
            return $request->user();
        });

        // Reenvío autenticado
        Route::post('/onboarding/resend-verification', [OnboardingController::class, 'resendAuthenticated'])
            ->middleware('throttle:5,1');
    });
});

Route::middleware([
    'auth:sanctum',
    'organization',
])
    ->prefix('onboarding')
    ->group(function () {

        // Estado actual (LA MAGIA DEL MAGO OSCURO)
        Route::get('/status', [OnboardingController::class, 'status']);

        // Avanzar paso manualmente (cuando completes forms)
        Route::post('/advance', [OnboardingController::class, 'advance']); // rombi - no se utiliza

        // (Opcional) marcar onboarding completo
        Route::post('/complete', [OnboardingController::class, 'complete']);
    });


/*
|--------------------------------------------------------------------------
| ME (contexto del usuario autenticado)
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| TODO: Seguridad
|--------------------------------------------------------------------------
|
| Implementar middleware UpdateUserSessionMiddleware.
|
| Objetivo:
| - Actualizar user_sessions.last_activity_at en cada request autenticado.
| - Evitar escribir en BD en cada petición (actualizar cada 5 minutos aprox.).
| - Permitir mostrar la "Última actividad" real en el módulo Seguridad.
|
| Se pospone para priorizar el MVP y salir a producción.
|
*/

/*
|--------------------------------------------------------------------------
| TODO (Post-ventas)
|--------------------------------------------------------------------------
| Crear comando para eliminar sesiones revocadas antiguas.
|
| Estrategia propuesta:
| - Conservar sesiones activas.
| - Conservar sesiones revocadas durante 30-90 días.
| - Ejecutar diariamente mediante Scheduler.
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth:sanctum',
    'organization',
    'branch',
    'subsystem'
])
    ->prefix('me')->group(function () {


        /*
        |--------------------------------------------------------------------------
        | TEMPORAL - ADMIN (creación de demos, actualizacion de planes)
        |--------------------------------------------------------------------------
        */
        Route::get('/admin/organizations', [AdminTemporalController::class, 'show']); // Funcional - Temporal
        Route::post('/admin/organizations/change-plan', [AdminTemporalController::class, 'changePlan']); // Funcional - Temporal
        Route::post('/admin/demo-organizations', [AdminTemporalController::class, 'createDemo']); // Funcional - Temporal


        /*
        |--------------------------------------------------------------------------
        | ACCOUNT
        |--------------------------------------------------------------------------
        */

        Route::get('/', [MeController::class, 'index']); // Lo consume AuthContextService (verificar)


        // Profile
        Route::get('/profile', [MeProfileController::class, 'index']); // Funcional
        Route::put('/profile', [MeProfileController::class, 'update']); // Funcional

        // Security
        Route::get('/sessions', [MeSecurityController::class, 'index']); // Funcional
        Route::delete(
            '/sessions/{session}',
            [MeSecurityController::class, 'destroy']
        ); // Funcional

        Route::delete('/sessions', [MeSecurityController::class, 'delete']); // Funcional

        Route::put(
            '/password',
            [MeSecurityController::class, 'changePassword']
        ); // Funcional


        // Subscription
        Route::get('/subscription', [MeController::class, 'subscription']); // Funcional

        // Usage
        Route::get('/usage', [MeUsageController::class, 'index']); // Funcional

        // Support
        Route::get('/support', [MeSupportController::class, 'index']); // Funcional

        Route::post('/support', [MeSupportController::class, 'store']); // Funcional

        Route::get('/support/{ticket}', [MeSupportController::class, 'show']); // Funcional (Obtiene ticket + conversación)

        Route::post('/support/{ticket}/messages', [MeSupportController::class, 'storeMessage']); // Funcional (Responder)

        Route::post('/support/{ticket}/reopen', [MeSupportController::class, 'reopen']); // Funcional (Reabrir (sólo si está cerrado)s)



        /*
        |--------------------------------------------------------------------------
        | NOTIFICATIONS (reglas para las notificaciones)
        |--------------------------------------------------------------------------
        */
        //Route::get('/notification-rules', [NotificationController::class, 'index']);
        //Route::patch('/notification-rules/{event}/{channel}', [NotificationController::class, 'toggle']);
        //Route::patch('/notification-rules/{event}/{channel}/recipients', [NotificationController::class, 'updateRecipients']);

        Route::get('/notification-preferences', [
            MeNotificationPreferenceController::class,
            'index'
        ]); // Funcional


        Route::put('/notification-preferences/{type}/{channel}', [
            MeNotificationPreferenceController::class,
            'update'
        ]); // Funcional


        /*
        |--------------------------------------------------------------------------
        | REPORTS
        |--------------------------------------------------------------------------
        */

        Route::get('/reports/summary', [
            MeReportController::class,
            'summary'
        ]); // Funcional

        Route::get('/reports/appointments', [
            MeReportController::class,
            'appointments'
        ]); // Funcional

        Route::get('/reports/revenue', [
            MeReportController::class,
            'revenue'
        ]); // Funcional

        Route::get('/reports/clients', [
            MeReportController::class,
            'clients'
        ]); // Funcional

        Route::get('/reports/services', [
            MeReportController::class,
            'services'
        ]); // Funcional

        Route::get('/reports/branches', [
            MeReportController::class,
            'branches'
        ]); // Funcional




        //Route::put('/', [MeController::class, 'update']);

        //Route::get('/systems', [MeController::class, 'systems']);
        // GET /api/me/systems

        //Route::get('/features', [MeController::class, 'features']);
        // GET /api/me/features

        //Route::get('/usage', [MeController::class, 'usage']);
        // GET /api/me/usage (opcional, futuro)



        Route::get('/dashboard', [DashboardController::class, 'DataDashboard']); // Funcional


        /*
    |--------------------------------------------------------------------------
    | Organización
    |--------------------------------------------------------------------------
    */
        Route::get('/organization', [OrganizationController::class, 'organization']);
        Route::put('/organization', [OrganizationController::class, 'updateOrganization']); // rombi - onboarding
        Route::post('/organization/logo', [OrganizationController::class, 'uploadLogo']);
        Route::delete('/organization/logo', [OrganizationController::class, 'deleteLogo']);
        Route::patch('/organization/bookingEnabled', [OrganizationController::class, 'bookingEnabled']);

        /*
    |--------------------------------------------------------------------------
    | BRANCHES (Sucursales de la organización)
    |--------------------------------------------------------------------------
    */
        Route::get('/branches', [BranchController::class, 'index']);
        Route::post('/branches', [BranchController::class, 'store']);
        Route::get('/branches/{branch}', [BranchController::class, 'show']);
        Route::put('/branches/{branch}', [BranchController::class, 'update']);
        Route::patch('/branches/{branchId}/status', [BranchController::class, 'updateStatus']);
        Route::delete('/branches/{branchId}', [BranchController::class, 'destroy']);

        /*
    |--------------------------------------------------------------------------
    | TEAM (admins, staff, recepcionistas, invitados)
    |--------------------------------------------------------------------------
    */
        Route::get('/team', [TeamController::class, 'index']); // Funcional
        Route::post('/team', [TeamController::class, 'store']); // Funcional
        Route::put('/team/{id}', [TeamController::class, 'update']); // Funcional
        // Activa / Desactiva a miembro del equipo
        Route::patch('/team/{id}/toggle-access', [TeamController::class, 'toggleAccess']); // Funcional
        //Route::post('/team/{id}/suspend', [TeamController::class, 'suspend']);
        //Route::post('/team/{id}/activate', [TeamController::class, 'activate']);
        Route::delete('/team/{id}/avatar', [TeamController::class, 'deleteAvatar']);


        /*
        |--------------------------------------------------------------------------
        | APPOINTMENTS (CITAS DEL USUARIO AUTENTICADO)
        |--------------------------------------------------------------------------
        */
        Route::get('/appointments', [AppointmentController::class, 'index']); // Funcional
        Route::post('/appointments', [AppointmentController::class, 'store']); // Funcional

        Route::post('/appointments/{appointment}/confirm', [AppointmentController::class, 'confirm']);
        Route::post('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancel']);
        Route::post('/appointments/{appointment}/reschedule', [AppointmentController::class, 'reschedule']);
        Route::post('/appointments/{appointment}/complete', [AppointmentController::class, 'complete']);
        Route::post('/appointments/{appointment}/no-show', [AppointmentController::class, 'noShow']);



        /*
    |--------------------------------------------------------------------------
    | SERVICES (Servicios de la organización)
    |--------------------------------------------------------------------------
    */
        Route::get('/services', [ServiceController::class, 'index']); // Administración
        //Route::get('/services/list', [ServiceController::class, 'list']); // select interno

        // Selector interno (Citas, Configuración Horario de Atención)
        Route::get('/service-variants/list', [ServiceController::class, 'listVariants']);

        //Route::get('/my-services', [ServiceController::class, 'my-services']); // servicios del staff autenticado

        // Cargar staff dependiendo de la variante seleccionada (Citas)
        Route::get('/service-variants/{variantId}/staff', [ServiceController::class, 'staff']);
        // /public/services → web pública

        Route::post('/services', [ServiceController::class, 'store']);
        Route::patch('/services/{service}/status', [ServiceController::class, 'updateStatus']);
        //Route::get('/services/{service}', [ServiceController::class, 'show']);

        // Actualizar servicio con variantes
        Route::put('/services/{service}', [ServiceController::class, 'update']);
        //Route::delete('/services/{service}', [ServiceController::class, 'destroy']);

        // Cambiar estatus de una variante de servicio
        Route::patch('/service-variants/{variant}/status', [ServiceController::class, 'updateVariantStatus']);
        // Subir imagen
        Route::post('/service-variants/{variant}/image', [ServiceController::class, 'uploadImage']);
        // Eliminar imagen
        Route::delete('/service-variants/{variant}/image', [ServiceController::class, 'deleteImage']);

        // v1 para Configuración - Agenda
        Route::get('/schedule-settings', [ScheduleSettingController::class, 'getSchedule']);
        Route::put('/schedule-settings', [ScheduleSettingController::class, 'updateSchedule']);

        /*
    |--------------------------------------------------------------------------
    | STAFF MEMBERS (Profesionales unificados)
    |--------------------------------------------------------------------------
    */
        Route::get('/staff-members', [StaffMemberController::class, 'index']);
        //Route::post('/staff-members', [StaffMemberController::class, 'store']);
        //Route::get('/staff-members/{staffMember}', [StaffMemberController::class, 'show']);
        //Route::put('/staff-members/{staffMember}', [StaffMemberController::class, 'update']);
        //Route::delete('/staff-members/{staffMember}', [StaffMemberController::class, 'destroy']);

        /*
    |--------------------------------------------------------------------------
    | STAFF MEMBERS (Servicios)
    |--------------------------------------------------------------------------
    */
        Route::get(
            '/staff-members/{staffMember}/service-variants',
            [StaffMemberController::class, 'serviceVariants']
        );
        Route::put(
            '/staff-members/{staffMember}/service-variants',
            [StaffMemberController::class, 'syncServiceVariants']
        );

        /*
    |--------------------------------------------------------------------------
    | STAFF MEMBER - AGENDA
    |--------------------------------------------------------------------------
    */
        // CONFIGURACIÓN
        Route::get(
            '/staff-members/{staffMember}/agenda',
            [StaffMemberAgendaController::class, 'show']
        );

        Route::put(
            '/staff-members/{staffMember}/agenda',
            [StaffMemberAgendaController::class, 'update']
        );

        // BLOQUEOS MANUALES
        Route::post(
            '/staff-members/{staffMember}/blocked-slots',
            [StaffMemberAgendaController::class, 'storeBlock']
        );

        Route::put(
            '/staff-members/{staffMember}/blocked-slots/{block}',
            [StaffMemberAgendaController::class, 'updateBlock']
        );

        Route::delete(
            '/staff-members/{staffMember}/blocked-slots/{block}',
            [StaffMemberAgendaController::class, 'deleteBlock']
        );

        /*
    |--------------------------------------------------------------------------
    | STAFF MEMBER - NON WORKING DAYS
    |--------------------------------------------------------------------------
    */
        Route::get(
            '/staff-members/{staffMember}/non-working-days',
            [StaffMemberNonWorkingDayController::class, 'index']
        );


        /*
    |--------------------------------------------------------------------------
    | STAFF MEMBER - SCHEDULES (si los manejas separados)
    |--------------------------------------------------------------------------
    */
        Route::get(
            '/staff-members/{staffMember}/schedules',
            [StaffMemberScheduleController::class, 'index']
        );

        Route::put(
            '/staff-members/{staffMember}/schedules',
            [StaffMemberScheduleController::class, 'update']
        );



        /*
    |--------------------------------------------------------------------------
    | CLIENTES
    |--------------------------------------------------------------------------
    */
        Route::get('/clients', [ClientController::class, 'index']);
        // Select interno (consultar la lista de clientes activos y no bloqueados)
        Route::get('/clients/list', [ClientController::class, 'list']);
        // Crear cliente (con sus mascotas de ser el caso)
        Route::post('/clients', [ClientController::class, 'store']);
        // Crear cliente rápido (para módulo de citas)
        Route::post('/clients/quick-create', [ClientController::class, 'quickCreate']);
        // Mostrar detalle de cliente
        Route::get('/clients/{client}', [ClientController::class, 'show']);
        // Actualizar cliente
        Route::put('/clients/{client}', [ClientController::class, 'update']);
        // Elimnar cliente (soft delete o force delete dependiendo el caso)
        Route::delete('/clients/{client}', [ClientController::class, 'destroy']);
        // Actualizar estatus
        Route::patch('/clients/{clientId}/status', [ClientController::class, 'updateStatus']);
        // Bloquear / Desbloquear
        Route::patch('/clients/{clientId}/block', [ClientController::class, 'updateBlock']);
        // Buscar las mascotas de un cliente
        Route::get('/clients/{client}/pets', [ClientController::class, 'pets']);

        /*
    |--------------------------------------------------------------------------
    | CLIENTE - CITAS
    |--------------------------------------------------------------------------
    */
        Route::get(
            '/clients/{client}/appointments',
            [\App\Http\Controllers\Api\ClientAppointmentController::class, 'index']
        );

        /*
    |--------------------------------------------------------------------------
    | CLIENTE - NOTAS (futuro clínico)
    |--------------------------------------------------------------------------
    */
        Route::get(
            '/clients/{client}/notes',
            [\App\Http\Controllers\Api\ClientNoteController::class, 'index']
        );

        Route::post(
            '/clients/{client}/notes',
            [\App\Http\Controllers\Api\ClientNoteController::class, 'store']
        );
    });



/*
|--------------------------------------------------------------------------
| PUBLIC BOOKING (sin autenticación)
|--------------------------------------------------------------------------
*/

Route::prefix('v1/public-booking')
    ->middleware(['throttle:60,1']) // Para PR 15, 1 -> 15 peticiones por minuto
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Planes de ROMBI
        |--------------------------------------------------------------------------
        */
        Route::get('/plans', [PublicPlansController::class, 'getPlans']);

        /*
        |--------------------------------------------------------------------------
        | Organization booking entry
        |--------------------------------------------------------------------------
        */
        Route::get(
            '{organization:slug}',
            [PublicBookingEntryController::class, 'organization']
        )->missing(function () {
            abort(404, 'La organización solicitada no existe');
        });

        /*
        |--------------------------------------------------------------------------
        | Branch booking entry
        |--------------------------------------------------------------------------
        */

        Route::get(
            '{organization:slug}/{branch:slug}',
            [PublicBookingEntryController::class, 'branch']
        )->missing(function () {
            abort(404, 'La organización solicitada no existe');
        });

        /*
        |--------------------------------------------------------------------------
        | Branch - services-variant
        |--------------------------------------------------------------------------
        */
        Route::get(
            '{organization:slug}/{branch:slug}/services',
            [PublicBookingServicesController::class, 'services']
        )->missing(function () {
            abort(404, 'La organización solicitada no existe');
        });

        /*
        |--------------------------------------------------------------------------
        | Variant availability - el calendario de días
        |--------------------------------------------------------------------------
        */
        Route::get(
            'variants/{variant}/availability',
            [PublicBookingAvailabilityController::class, 'availability']
        );

        /*
        |--------------------------------------------------------------------------
        | Variant availability - fecha y hora concreta
        |--------------------------------------------------------------------------
        */
        Route::get(
            'variants/{variant}/timeslots',
            [PublicBookingTimeslotController::class, 'timeslots']
        );

        /*
        |--------------------------------------------------------------------------
        | Booking creation
        |--------------------------------------------------------------------------
        */
        Route::post(
            'bookings',
            [PublicBookingController::class, 'store']
        );

        /*
        |--------------------------------------------------------------------------
        | Booking actions (correo)
        |--------------------------------------------------------------------------
        */
        Route::post(
            '{organization:slug}/{branch:slug}/actions/{token}',
            [PublicBookingActionController::class, 'handle']
        )->missing(function () {
            abort(404, 'La organización solicitada no existe');
        });

        /*
        |--------------------------------------------------------------------------
        | Booking management
        |--------------------------------------------------------------------------
        */

        // Consultar cita
        Route::get(
            '{organization:slug}/{branch:slug}/bookings/{reference}',
            [PublicBookingManageController::class, 'show']
        )->missing(function () {
            abort(404, 'La organización solicitada no existe');
        });

        // Cancelar cita
        Route::post(
            '{organization:slug}/{branch:slug}/bookings/{reference}/cancel',
            [PublicBookingManageController::class, 'cancel']
        )->missing(function () {
            abort(404, 'La organización solicitada no existe');
        });

        // Reagendar cita
        Route::post(
            '{organization:slug}/{branch:slug}/bookings/{reference}/reschedule',
            [PublicBookingManageController::class, 'reschedule']
        )->missing(function () {
            abort(404, 'La organización solicitada no existe');
        });
    });



/**
 * @deprecated
 * Legacy booking API.
 * Remove after full migration to v1/public-booking
 */
Route::prefix('v1/public')
    ->middleware(['throttle:60,1'])
    ->group(function () {


        /*
        |--------------------------------------------------------------------------
        | Public organization entry
        |--------------------------------------------------------------------------
        */


        // Organización pública
        Route::get(
            '{organization:slug}',
            [\App\Http\Controllers\Api\PublicOrganizationController::class, 'show']
        );

        /*
        |--------------------------------------------------------------------------
        | Booking engine
        |--------------------------------------------------------------------------
        */


        // Servicios públicos de la organización
        Route::get(
            '{organization:slug}/services',
            [\App\Http\Controllers\Api\PublicBookingController::class, 'services']
        );



        // Disponibilidad de agenda - un día
        Route::get(
            '{organization:slug}/availability',
            [\App\Http\Controllers\Api\PublicBookingController::class, 'availability']
        );
        // Disponibilidad de agenda - varios días
        Route::get(
            '{organization:slug}/availability-range',
            [\App\Http\Controllers\Api\PublicBookingController::class, 'availabilityRange']
        );

        // Crear cita
        Route::post(
            '{organization:slug}/appointments',
            [\App\Http\Controllers\Api\PublicBookingController::class, 'store']
        )->middleware('throttle:booking');
    });
