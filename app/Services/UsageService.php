<?php

namespace App\Services;

use App\Models\Branch;
use App\Models\Client;
use App\Models\Organization;
use Illuminate\Support\Facades\DB;

class UsageService
{
    public function __construct(
        protected FeatureService $featureService,
        protected FeatureUsageService $featureUsageService,
    ) {}

    public function summary(
        Organization $organization,
        int $userId,
        string $subsystemKey
    ): array {

        return [

            $this->messages(
                $organization,
                $userId,
                $subsystemKey
            ),

            $this->appointments(
                $organization,
                $userId,
                $subsystemKey
            ),

            $this->clients(
                $organization,
                $userId,
                $subsystemKey
            ),

            $this->services(
                $organization,
                $userId,
                $subsystemKey
            ),

            $this->team(
                $organization,
                $userId,
                $subsystemKey
            ),

            $this->branches(
                $organization,
                $userId,
                $subsystemKey
            ),

        ];
    }

    private function appointments(
        Organization $organization,
        int $userId,
        string $subsystemKey
    ): array {

        $summary = $this->featureUsageService->summary(
            $organization,
            $subsystemKey,
            'agenda'
        );

        return $this->item(
            'agenda',
            'Citas',
            $summary['used'],
            $summary['limit']
        );
    }

    private function clients(
        Organization $organization,
        int $userId,
        string $subsystemKey
    ): array {

        $limit = $this->featureService->finalLimit(
            $organization,
            $userId,
            "{$subsystemKey}.clients"
        );

        $used = Client::where(
            'organization_id',
            $organization->id
        )->count();

        return $this->item(
            'clients',
            'Clientes',
            $used,
            $limit
        );
    }

    private function services(
        Organization $organization,
        int $userId,
        string $subsystemKey
    ): array {

        $limit = $this->featureService->finalLimit(
            $organization,
            $userId,
            "{$subsystemKey}.services",
            "extra_services"
        );

        $used = $organization->services()->count();

        return $this->item(
            'services',
            'Servicios',
            $used,
            $limit
        );
    }

    private function team(
        Organization $organization,
        int $userId,
        string $subsystemKey
    ): array {

        $limit = $this->featureService->finalLimit(
            $organization,
            $userId,
            "{$subsystemKey}.team"
        );

        $used = DB::table('staff_members as sm')

            ->leftJoin(
                'branch_user_access as bua',
                'bua.staff_member_id',
                '=',
                'sm.id'
            )

            ->leftJoin(
                'roles as r',
                'r.id',
                '=',
                'bua.role_id'
            )

            ->where(
                'sm.organization_id',
                $organization->id
            )

            ->where(
                'sm.is_active',
                true
            )

            ->where(function ($q) {

                $q->whereNull('r.key')
                    ->orWhereNotIn('r.key', [
                        //'owner',
                        'root'
                    ]);
            })

            ->distinct('sm.id')
            ->count('sm.id');

        return $this->item(
            'team',
            'Equipo',
            $used,
            $limit
        );
    }

    private function branches(
        Organization $organization,
        int $userId,
        string $subsystemKey
    ): array {

        $limit = $this->featureService->finalLimit(
            $organization,
            $userId,
            "{$subsystemKey}.branches"
        );

        $used = Branch::where(
            'organization_id',
            $organization->id
        )->count();

        return $this->item(
            'branches',
            'Sucursales',
            $used,
            $limit
        );
    }

    private function messages(
        Organization $organization,
        int $userId,
        string $subsystemKey
    ): array {

        $summary = $this->featureUsageService->summary(
            $organization,
            $subsystemKey,
            'messages'
        );

        return $this->item(
            'messages',
            'Mensajes',
            $summary['used'],
            $summary['limit']
        );
    }

    private function item(
        string $key,
        string $name,
        int $used,
        ?int $limit
    ): array {

        return [

            'key' => $key,

            'name' => $name,

            'used' => $used,

            'limit' => $limit,

            /*'percentage' => $limit === null
                ? null
                : min(
                    100,
                    (int) min(
                        100,
                        round(($used / $limit) * 100)
                    )
                ),*/

            'percentage' => $limit === null
                ? null
                : round(
                    ($used / max($limit, 1)) * 100
                ),

            'limit_type' => $limit === null
                ? 'unlimited'
                : 'quantity',

        ];
    }
}
