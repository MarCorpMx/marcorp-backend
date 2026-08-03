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
        Schema::create('users', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Identidad
            |--------------------------------------------------------------------------
            */

            $table->string('username', 255)->nullable()->unique();

            // Nombre completo (compatibilidad y búsquedas)
            $table->string('name');

            $table->string('first_name', 100);

            $table->string('last_name', 100)->nullable();

            $table->string('job_title', 150)->nullable();

            $table->string('avatar_url', 2048)->nullable();

            $table->string('email')->unique();

            $table->json('phone')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Seguridad
            |--------------------------------------------------------------------------
            */

            $table->timestamp('email_verified_at')->nullable();

            $table->timestamp('last_verification_sent_at')->nullable();

            $table->string('password');

            $table->enum('status', [
                'active',
                'inactive',
                'blocked'
            ])->default('active');

            $table->boolean('is_super_admin')->default(false);

            $table->timestamp('last_login_at')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Preferencias
            |--------------------------------------------------------------------------
            */

            $table->string('language', 10)
                ->default('es-MX');

            $table->string('timezone', 100)
                ->default('America/Mexico_City');

            $table->string('date_format', 30)
                ->default('DD/MM/YYYY');

            $table->enum('time_format', [
                '12',
                '24'
            ])->default('24');

            $table->enum('theme', [
                'system',
                'light',
                'dark'
            ])->default('dark');

            /*
            |--------------------------------------------------------------------------
            | Dirección
            |--------------------------------------------------------------------------
            */

            $table->json('address')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Legal
            |--------------------------------------------------------------------------
            */

            $table->boolean('accepted_terms')->default(false);

            $table->timestamp('accepted_terms_at')->nullable();

            $table->string('accepted_terms_ip', 45)->nullable();

            $table->string('legal_version', 20)->nullable();

            /*
            |--------------------------------------------------------------------------
            | Marketing
            |--------------------------------------------------------------------------
            */

            $table->boolean('accept_marketing')->default(false);

            $table->timestamp('accept_marketing_at')->nullable();

            $table->string('accept_marketing_ip', 45)->nullable();

            /*
            |--------------------------------------------------------------------------
            | Laravel
            |--------------------------------------------------------------------------
            */

            $table->rememberToken();

            $table->timestamps();

            $table->softDeletes();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
