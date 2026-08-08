<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organization_notification_preferences', function (Blueprint $table) {

            $table->id();

            // =========================================
            // ORGANIZACIÓN && BRANCH
            // =========================================

            $table->foreignId('organization_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('branch_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();


            // =========================================
            // EVENTO
            // =========================================

            $table->string('type');

            /*
             * Ejemplos:
             *
             * appointment_created
             * appointment_confirmed
             * appointment_cancelled
             * appointment_rescheduled
             * appointment_reminder
             *
             * En el futuro:
             *
             * contact_form_received
             * contact_auto_reply
             * payment_received
             * subscription_expiring
             * etc.
             */


            // =========================================
            // CANAL
            // =========================================

            $table->string('channel');

            /*
             * email
             * whatsapp
             * sms
             *
             * Actualmente:
             * email
             *
             * Futuro:
             * whatsapp
             * sms
             */


            // =========================================
            // DESTINATARIO
            // =========================================

            $table->string('recipient_type');

            /*
             * client
             * admin
             *
             * Futuro:
             * custom
             * staff
             * etc.
             */


            // =========================================
            // ESTADO
            // =========================================

            $table->boolean('is_enabled')
                ->default(true);


            // =========================================
            // CONFIGURACIÓN FUTURA
            // =========================================

            $table->json('settings')
                ->nullable();

            /*
             * Reservado para configuraciones específicas
             * del tipo de notificación.
             *
             * Ejemplo futuro:
             *
             * {
             *     "delay_minutes": -1440,
             *     "days_before": 1
             * }
             *
             * No lo utilizaremos todavía.
             */


            $table->timestamps();


            // =========================================
            // UNIQUE
            // =========================================

            $table->unique([
                'organization_id',
                'branch_id',
                'type',
                'channel',
                'recipient_type',
            ], 'onp_org_branch_type_channel_recipient_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'organization_notification_preferences'
        );
    }
};
