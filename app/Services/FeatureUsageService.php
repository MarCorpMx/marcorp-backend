<?php

namespace App\Services;

use Carbon\Carbon;

use App\Models\Feature;
use App\Models\Subsystem;
use App\Models\Organization;
use App\Models\OrganizationFeatureUsage;

use App\Exceptions\PlanLimitException;

use Illuminate\Support\Facades\DB;

class FeatureUsageService
{
    public function __construct(
        protected FeatureService $featureService
    ) {}

    /**
     * Obtiene (o crea) el registro de consumo del mes actual.
     */
    private function usageRow(
        Organization $organization,
        string $subsystemKey,
        string $featureKey,
        bool $lockForUpdate = false
    ): OrganizationFeatureUsage {

        $subsystem = Subsystem::where('key', $subsystemKey)->firstOrFail();

        $feature = Feature::where(
            'subsystem_id',
            $subsystem->id
        )
            ->where('key', $featureKey)
            ->firstOrFail();

        $now = now();

        if (!$lockForUpdate) {

            return OrganizationFeatureUsage::firstOrCreate(
                [
                    'organization_id' => $organization->id,
                    'subsystem_id'    => $subsystem->id,
                    'feature_id'      => $feature->id,
                    'year'            => $now->year,
                    'month'           => $now->month,
                ],
                [
                    'used' => 0,
                ]
            );
        }

        /*
    |--------------------------------------------------------------------------
    | Dentro de una transacción bloqueamos la fila.
    |--------------------------------------------------------------------------
    */

        $row = OrganizationFeatureUsage::query()
            ->where('organization_id', $organization->id)
            ->where('subsystem_id', $subsystem->id)
            ->where('feature_id', $feature->id)
            ->where('year', $now->year)
            ->where('month', $now->month)
            ->lockForUpdate()
            ->first();

        if ($row) {
            return $row;
        }

        return OrganizationFeatureUsage::create([
            'organization_id' => $organization->id,
            'subsystem_id'    => $subsystem->id,
            'feature_id'      => $feature->id,
            'year'            => $now->year,
            'month'           => $now->month,
            'used'            => 0,
        ]);
    }

    /**
     * Incrementa consumo.
     */
    public function increment(
        Organization $organization,
        string $subsystemKey,
        string $featureKey,
        int $quantity = 1
    ): int {

        $row = $this->usageRow(
            $organization,
            $subsystemKey,
            $featureKey
        );

        $row->increment('used', $quantity);

        return $row->fresh()->used;
    }

    /**
     * Disminuye consumo.
     */
    public function decrement(
        Organization $organization,
        string $subsystemKey,
        string $featureKey,
        int $quantity = 1
    ): int {

        $row = $this->usageRow(
            $organization,
            $subsystemKey,
            $featureKey
        );

        $row->used = max(
            0,
            $row->used - $quantity
        );

        $row->save();

        return $row->used;
    }

    /**
     * Cuánto lleva consumido.
     */
    public function used(
        Organization $organization,
        string $subsystemKey,
        string $featureKey
    ): int {

        return $this->usageRow(
            $organization,
            $subsystemKey,
            $featureKey
        )->used;
    }

    /**
     * Cuánto le queda.
     *
     * null = ilimitado
     */
    public function remaining(
        Organization $organization,
        string $subsystemKey,
        string $featureKey,
        ?string $addonKey = null
    ): ?int {

        $limit = $this->featureService->finalLimit(
            $organization,
            null,
            "{$subsystemKey}.{$featureKey}",
            $addonKey
        );

        if ($limit === null) {
            return null;
        }

        return max(
            0,
            $limit - $this->used(
                $organization,
                $subsystemKey,
                $featureKey
            )
        );
    }

    /**
     * ¿Puede consumir?
     */
    public function canConsume(
        Organization $organization,
        string $subsystemKey,
        string $featureKey,
        int $quantity = 1,
        ?string $addonKey = null
    ): bool {

        $remaining = $this->remaining(
            $organization,
            $subsystemKey,
            $featureKey,
            $addonKey
        );

        if ($remaining === null) {
            return true;
        }

        return $remaining >= $quantity;
    }

    /**
     * Consume créditos.
     *
     * true = consumido
     * false = límite alcanzado
     */
    public function consume(
        Organization $organization,
        string $subsystemKey,
        string $featureKey,
        int $quantity = 1
    ): void {

        DB::transaction(function () use (
            $organization,
            $subsystemKey,
            $featureKey,
            $quantity
        ) {

            $usage = $this->usageRow(
                $organization,
                $subsystemKey,
                $featureKey,
                true
            );

            $limit = $this->featureService->finalLimit(
                $organization,
                null,
                "{$subsystemKey}.{$featureKey}"
            );

            if (
                $limit !== null &&
                ($usage->used + $quantity) > $limit
            ) {
                throw new PlanLimitException(
                    $featureKey,
                    $this->limitMessage($featureKey)
                );
            }

            $usage->increment('used', $quantity);
        });
    }

    public function summary(
        Organization $organization,
        string $subsystemKey,
        string $featureKey
    ): array {

        $limit = $this->featureService->finalLimit(
            $organization,
            null,
            "{$subsystemKey}.{$featureKey}"
        );

        $used = $this->used(
            $organization,
            $subsystemKey,
            $featureKey
        );

        return [
            'limit' => $limit,
            'used' => $used,
            'remaining' => $limit === null ? null : max(0, $limit - $used),
            'unlimited' => $limit === null,
        ];
    }


    private function limitMessage(string $featureKey): string
    {
        return match ($featureKey) {

            'agenda' =>
            'Has alcanzado el límite mensual de citas de tu plan.',

            'messages' =>
            'Has alcanzado el límite mensual de mensajes de tu plan.',

            'services' =>
            'Has alcanzado el límite de servicios de tu plan.',

            'clients' =>
            'Has alcanzado el límite de clientes de tu plan.',

            'team' =>
            'Has alcanzado el límite de miembros del equipo.',

            'branches' =>
            'Has alcanzado el límite de sucursales de tu plan.',

            default =>
            'Has alcanzado el límite de esta función.',
        };
    }
}
