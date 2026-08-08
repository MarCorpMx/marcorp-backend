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
        Schema::create('organization_feature_usages', function (Blueprint $table) {
            $table->id();

            /*
    |--------------------------------------------------------------------------
    | Organización
    |--------------------------------------------------------------------------
    */

            $table->foreignId('organization_id')
                ->constrained()
                ->cascadeOnDelete();

            /*
    |--------------------------------------------------------------------------
    | Subsistema
    |--------------------------------------------------------------------------
    */

            $table->foreignId('subsystem_id')
                ->constrained()
                ->cascadeOnDelete();

            /*
    |--------------------------------------------------------------------------
    | Feature
    |--------------------------------------------------------------------------
    */

            $table->foreignId('feature_id')
                ->constrained()
                ->cascadeOnDelete();

            /*
    |--------------------------------------------------------------------------
    | Período
    |--------------------------------------------------------------------------
    */

            $table->unsignedSmallInteger('year');

            $table->unsignedTinyInteger('month');

            /*
    |--------------------------------------------------------------------------
    | Consumo
    |--------------------------------------------------------------------------
    */

            $table->unsignedInteger('used')->default(0);

            $table->timestamps();

            /*
    |--------------------------------------------------------------------------
    | Índices
    |--------------------------------------------------------------------------
    */

            $table->unique(
                [
                    'organization_id',
                    'subsystem_id',
                    'feature_id',
                    'year',
                    'month'
                ],
                'org_feature_usage_unique'
            );

            $table->index(
                [
                    'organization_id',
                    'year',
                    'month'
                ],
                'org_feature_usage_period_idx'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organization_feature_usages');
    }
};
