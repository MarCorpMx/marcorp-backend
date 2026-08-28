<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactMessageRequest;


use App\Models\Organization;
use App\Models\ContactMessage;

use App\Services\NotificationService;
use App\Services\Organization\OrganizationPlanService;
use App\Services\ContactMessageNotificationService;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class ContactMessageController extends Controller
{

    public function __construct(
        protected NotificationService $notificationService,
        protected OrganizationPlanService $organizationPlanService,
        protected ContactMessageNotificationService $contactMessageNotificationService
    ) {}

    public function store(StoreContactMessageRequest $request)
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
            //app()->environment('production')
            //app()->environment('local')
            //&&
            (
                !$formTime ||
                ($difference !== null && $difference >= 0 && $difference < 3)
            )
        ) {

            /*Log::info('CONTACT FORM TIME', [
                'form_time' => $request->input('form_time'),
                'form_time_int' => $formTime,
                'now' => now()->timestamp,
                'difference' => $formTime
                    ? now()->timestamp - $formTime
                    : null,
                'environment' => app()->environment(),
            ]);*/

            abort(
                429,
                'Solicitud demasiado rápida.'
            );
        }

        // Validar que existe la organización
        $organization = Organization::query()
            ->where('slug', $request->organization_slug)
            ->first();

        if (!$organization) {
            return response()->json([
                'ok' => false,
                'message' => 'La página de contacto no está disponible actualmente.'
            ], 403);
        }

        // Validar que este activa
        if (!$organization->isActive()) {
            return response()->json([
                'ok' => false,
                'message' => 'La página de contacto se encuentra temporalmente deshabilitada.'
            ], 403);
        }

        // Validamos el plan
        if (
            !$this->organizationPlanService->isActiveSubscription(
                $organization,
                'web'
            )
        ) {

            return response()->json([
                'ok' => false,
                'message' => 'Esta organización no tiene habilitado el formulario de contacto.'
            ], 403);
        }


        // reCAPTCHA únicamente para MarCorp
        if ($organization->slug === 'marcorp') {
            $this->validateRecaptcha($request);
        }


        // Guardar mensaje en DB
        $contactMessage = ContactMessage::create([
            'uuid' => Str::uuid(),

            'organization_id' => $organization->id,

            'first_name' => $request->first_name,
            'last_name' => $request->last_name,

            'email' => $request->email,

            'business_name' => $request->business_name,

            'subject' => $request->subject,

            'phone' => $request->phone,

            'services' => $request->services,

            'custom_fields' => $request->custom_fields ?? [],

            'source' => $request->source, // 'source' => 'landing'

            'message' => $request->message,

            'status' => 'new',

            'ip_address' => $request->ip(),
            'user_agent' => substr(
                $request->userAgent() ?? '',
                0,
                255
            ),
        ]);

        $this->contactMessageNotificationService->sendCreated(
            $contactMessage
        );

        $successMessage = $organization->metadata['contact_success_message']
            ?? 'Gracias por contactarnos. Te responderemos pronto.';

        return response()->json([
            'ok' => true,
            'message' => $successMessage
        ], 201);
    }

    private function validateRecaptcha(
        StoreContactMessageRequest $request
    ): void {
        $token = $request->input('recaptcha_token');

        if (!$token) {
            abort(
                403,
                'No se pudo validar el reCAPTCHA.'
            );
        }

        $response = Http::asForm()
            ->post(
                'https://www.google.com/recaptcha/api/siteverify',
                [
                    'secret' => config('services.recaptcha.secret_marcorp'),
                    'response' => $token,
                    'remoteip' => $request->ip(),
                ]
            );

        if (!$response->successful() || !$response->json('success')) {
            abort(
                403,
                'No se pudo validar el reCAPTCHA.'
            );
        }
    }
}
