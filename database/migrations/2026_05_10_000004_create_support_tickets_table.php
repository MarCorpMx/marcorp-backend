<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('support_tickets', function (Blueprint $table) {

            $table->id();

            $table->foreignId('organization_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Identificación
            |--------------------------------------------------------------------------
            */

            $table->unsignedBigInteger('ticket_number')->unique();
            $table->string('ticket_code', 20)->unique();

            /*
            |--------------------------------------------------------------------------
            | Información
            |--------------------------------------------------------------------------
            */

            $table->string('subject', 200);

            $table->enum('category', [
                'technical',
                'billing',
                'account',
                'feature',
                'other',
            ])->default('technical');

            /*
            |--------------------------------------------------------------------------
            | Estado
            |--------------------------------------------------------------------------
            */

            $table->enum('status', [
                'open',
                'pending',
                'resolved',
                'closed',
            ])->default('open');

            $table->enum('priority', [
                'low',
                'normal',
                'high',
                'urgent',
            ])->default('normal');

            /*
            |--------------------------------------------------------------------------
            | Asignación (futuro)
            |--------------------------------------------------------------------------
            */

            $table->foreignId('assigned_user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();


            /*
            |--------------------------------------------------------------------------
            | Contestación
            |--------------------------------------------------------------------------
            */

            $table->timestamp('last_message_at')->nullable();

            $table->boolean('last_message_is_staff')->default(false);

            /*
            |--------------------------------------------------------------------------
            | Control
            |--------------------------------------------------------------------------
            */

            $table->timestamp('first_response_at')->nullable();

            $table->timestamp('resolved_at')->nullable();

            $table->timestamp('closed_at')->nullable();

            $table->timestamps();

            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('support_tickets');
    }
};
