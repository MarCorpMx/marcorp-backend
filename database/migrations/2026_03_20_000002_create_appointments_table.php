<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();

            $table->uuid('uuid')->unique();
            $table->string('reference_code')->nullable()->unique();

            /*
            |--------------------------------------------------------------------------
            | Contexto
            |--------------------------------------------------------------------------
            */
            $table->foreignId('organization_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('branch_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('branch_service_variant_id')
                ->constrained('branch_service_variant')
                ->cascadeOnDelete();

            $table->foreignId('staff_member_id')
                ->nullable()
                ->constrained('staff_members')
                ->nullOnDelete();

            $table->foreignId('client_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();


            $table->foreignId('pet_id')
                ->nullable()
                ->constrained('client_pets')
                ->nullOnDelete();

            // La cita pertenece a una serie recurrente.
            $table->foreignId('appointment_series_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Fecha / horario
            |--------------------------------------------------------------------------
            */
            $table->dateTime('start_datetime');
            $table->dateTime('end_datetime');

            $table->unsignedInteger('capacity_reserved')->default(1);

            /*
            |--------------------------------------------------------------------------
            | Citas recurrentes
            |--------------------------------------------------------------------------
            */
            $table->boolean('is_exception')
                ->default(false);
            // Sirve cuando UNA cita fue modificada.
            //Ejemplo:
            //todas las sesiones son lunes 6pm
            //pero una se movió a martes 8pm (is_exception = true)

            $table->dateTime('original_start_datetime')
                ->nullable(); // Sirve para saber cuál era la fecha original generada por la regla.


            /*
            |--------------------------------------------------------------------------
            | Modalidad
            |--------------------------------------------------------------------------
            */
            $table->string('mode', 50)->nullable();

            /*
            |--------------------------------------------------------------------------
            | Estado cita
            |--------------------------------------------------------------------------
            */
            $table->enum('status', [
                'pending',
                'confirmed',
                'completed',
                'rescheduled',
                'cancelled',
                'no_show'
            ])->default('pending');

            // Reagendar
            //$table->string('rescheduled_by', 30)->nullable();
            $table->foreignId('rescheduled_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamp('rescheduled_at')->nullable();
            $table->string('rescheduled_source', 30)->nullable();
            $table->text('reschedule_reason')->nullable();

            // Cancelar
            $table->foreignId('cancelled_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamp('cancelled_at')->nullable();
            $table->string('cancellation_source', 30)->nullable();
            $table->text('cancellation_reason')->nullable();


            $table->enum('source', [
                'public_web',
                'admin_panel'
            ])->default('public_web');

            /*
            |--------------------------------------------------------------------------
            | Pricing snapshot
            |--------------------------------------------------------------------------
            */

            // Precio original del servicio al reservar
            $table->decimal('base_price', 8, 2);

            // Descuento aplicado al momento de reservar
            $table->decimal('discount_amount', 8, 2)
                ->default(0);

            // Precio que el cliente aceptó al reservar
            $table->decimal('booked_price', 8, 2);

            // Importe real cobrado al completar la cita
            $table->decimal('final_price', 8, 2);

            // Propina
            $table->decimal('tip_amount', 8, 2)
                ->default(0);

            /*
            |--------------------------------------------------------------------------
            | Pago
            |--------------------------------------------------------------------------
            */

            $table->decimal('amount_paid', 8, 2)
                ->default(0);

            $table->string('payment_method', 50)
                ->nullable();


            /*
            |--------------------------------------------------------------------------
            | Anticipo
            |--------------------------------------------------------------------------
            */
            $table->decimal('deposit_amount', 8, 2)
                ->nullable();

            // Servicio:              $500
            // Descuento:             $100
            // Precio reservado:      $400
            // Venta real:            $700
            // Propina:               $100

            // base_price       = 500
            // discount_amount  = 100
            // booked_price     = 400
            // final_price      = 700
            // tip_amount       = 100



            $table->enum('deposit_status', [
                'not_required',
                'pending',
                'paid'
            ])->default('not_required');

            /*
            |--------------------------------------------------------------------------
            | Pago total
            |--------------------------------------------------------------------------
            */
            $table->enum('payment_status', [
                'pending',
                'partial',
                'paid'
            ])->default('pending');

            /*
            |--------------------------------------------------------------------------
            | Notas
            |--------------------------------------------------------------------------
            */
            $table->text('notes')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Reunión online
            |--------------------------------------------------------------------------
            */
            $table->string('meeting_url')->nullable();
            $table->string('meeting_provider')->nullable();
            $table->string('meeting_id')->nullable();

            // Snapshot del branch
            $table->json('branch_snapshot')->nullable();

            // Timezone
            $table->string('timezone')->nullable();

            // TimeStamps
            $table->timestamps();
            $table->softDeletes();

            /*
            |--------------------------------------------------------------------------
            | Índices
            |--------------------------------------------------------------------------
            */
            $table->index(['organization_id', 'start_datetime']);
            $table->index(['organization_id', 'branch_id']);
            $table->index(['staff_member_id', 'start_datetime', 'end_datetime']);
            $table->index(['branch_id', 'start_datetime']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
