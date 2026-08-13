<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Organization;
use App\Models\Branch;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class ReportService
{
    /*
    |--------------------------------------------------------------------------
    | QUERY BASE DE CITAS
    |--------------------------------------------------------------------------
    |
    | Todos los reportes V1 trabajan exclusivamente
    | sobre la organización y sucursal activa.
    |
    */

    private function appointmentsQuery(
        Organization $organization,
        Branch $branch,
        array $filters = []
    ): Builder {

        $query = Appointment::query()
            ->where(
                'appointments.organization_id',
                $organization->id
            )
            ->where(
                'appointments.branch_id',
                $branch->id
            );

        /*
        |--------------------------------------------------------------------------
        | Staff
        |--------------------------------------------------------------------------
        */

        if (!empty($filters['staff_id'])) {

            $query->where(
                'appointments.staff_member_id',
                $filters['staff_id']
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Servicio
        |--------------------------------------------------------------------------
        */

        if (!empty($filters['service_id'])) {

            $query->where(
                'appointments.branch_service_variant_id',
                $filters['service_id']
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Estado
        |--------------------------------------------------------------------------
        */

        if (!empty($filters['status'])) {

            $query->where(
                'appointments.status',
                $filters['status']
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Fecha inicial
        |--------------------------------------------------------------------------
        */

        if (!empty($filters['from'])) {

            $from = Carbon::parse(
                $filters['from']
            )->startOfDay();

            $query->where(
                'appointments.start_datetime',
                '>=',
                $from
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Fecha final
        |--------------------------------------------------------------------------
        */

        if (!empty($filters['to'])) {

            $to = Carbon::parse(
                $filters['to']
            )->endOfDay();

            $query->where(
                'appointments.start_datetime',
                '<=',
                $to
            );
        }

        return $query;
    }

    /**
     * |--------------------------------------------------------------------------
     * | INGRESOS
     * |--------------------------------------------------------------------------
     * |
     * | V1:
     * | - paid    → final_price
     * | - partial → deposit_amount
     * | - pending → 0
     * |
     * | En una futura versión, una tabla payments
     * | será la fuente definitiva de ingresos.
     * |--------------------------------------------------------------------------
     */

    private function revenueData(Builder $query): array
    {
        /*
        |--------------------------------------------------------------------------
        | Ventas de servicios COMPLETADAS
        |--------------------------------------------------------------------------
        |
        | final_price = importe real cobrado por el servicio
        |
        */

        $serviceRevenue = (clone $query)
            ->where('status', 'completed')
            ->where('payment_status', 'paid')
            ->sum('final_price');


        /*
        |--------------------------------------------------------------------------
        | Propinas
        |--------------------------------------------------------------------------
        |
        | La propina se registra al completar la cita.
        |
        */

        $tips = (clone $query)
            ->where('status', 'completed')
            ->where('payment_status', 'paid')
            ->sum('tip_amount');


        /*
        |--------------------------------------------------------------------------
        | Anticipos recibidos
        |--------------------------------------------------------------------------
        |
        | Una cita partial ya recibió dinero, pero todavía
        | tiene saldo pendiente.
        |
        */

        $partial = (clone $query)
            ->where('payment_status', 'partial')
            ->sum('deposit_amount');


        /*
        |--------------------------------------------------------------------------
        | Saldo pendiente
        |--------------------------------------------------------------------------
        |
        | pending:
        |   final_price
        |
        | partial:
        |   final_price - deposit_amount
        |
        */

        $pending = (clone $query)
            ->selectRaw('
            COALESCE(
                SUM(
                    CASE

                        WHEN payment_status = "pending"
                            THEN COALESCE(final_price, 0)

                        WHEN payment_status = "partial"
                            THEN GREATEST(
                                COALESCE(final_price, 0)
                                - COALESCE(deposit_amount, 0),
                                0
                            )

                        ELSE 0

                    END
                ),
                0
            ) as pending
        ')
            ->value('pending');


        /*
        |--------------------------------------------------------------------------
        | Total realmente cobrado
        |--------------------------------------------------------------------------
        |
        | paid:
        |   final_price + tip
        |
        | partial:
        |   deposit_amount
        |
        */

        $paid = $serviceRevenue + $tips;

        $total = $paid + $partial;


        return [

            // Venta real de servicios
            'service_revenue' => (float) $serviceRevenue,

            // Propinas
            'tips' => (float) $tips,

            // Dinero recibido de anticipos
            'partial' => (float) $partial,

            // Dinero pendiente de cobrar
            'pending' => (float) $pending,

            // Dinero efectivamente recibido
            'paid' => (float) $paid,

            // Total recibido incluyendo anticipos
            'total' => (float) $total,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | SUMMARY
    |--------------------------------------------------------------------------
    */

    public function summary(
        Organization $organization,
        Branch $branch,
        array $filters = []
    ): array {

        $query = $this->appointmentsQuery(
            $organization,
            $branch,
            $filters
        );

        $total = (clone $query)->count();

        $confirmed = (clone $query)
            ->where('status', 'confirmed')
            ->count();

        $completed = (clone $query)
            ->where('status', 'completed')
            ->count();

        $cancelled = (clone $query)
            ->where('status', 'cancelled')
            ->count();

        $pending = (clone $query)
            ->where('status', 'pending')
            ->count();

        $rescheduled = (clone $query)
            ->where('status', 'rescheduled')
            ->count();

        $noShow = (clone $query)
            ->where('status', 'no_show')
            ->count();

        $revenue = $this->revenueData($query);

        return [

            'appointments' => [
                'total' => $total,
                'confirmed' => $confirmed,
                'completed' => $completed,
                'cancelled' => $cancelled,
                'pending' => $pending,
                'rescheduled' => $rescheduled,
                'no_show' => $noShow,
            ],

            'revenue' => $revenue,
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | APPOINTMENTS
    |--------------------------------------------------------------------------
    */

    public function appointments(
        Organization $organization,
        Branch $branch,
        array $filters = []
    ) {

        return $this->appointmentsQuery(
            $organization,
            $branch,
            $filters
        )
            ->with([
                'client',
                'staffMember',
                'branch',
                'branchServiceVariant',
            ])
            ->orderBy(
                'start_datetime',
                'desc'
            )
            ->paginate(25);
    }


    /*
    |--------------------------------------------------------------------------
    | REVENUE
    |--------------------------------------------------------------------------
    */

    public function revenue(
        Organization $organization,
        Branch $branch,
        array $filters = []
    ): array {

        $query = $this->appointmentsQuery(
            $organization,
            $branch,
            $filters
        );

        $revenue = $this->revenueData($query);

        $completedCount = (clone $query)
            ->where('status', 'completed')
            ->count();

        $paidCount = (clone $query)
            ->where('status', 'completed')
            ->where('payment_status', 'paid')
            ->count();

        $partialCount = (clone $query)
            ->where('payment_status', 'partial')
            ->count();

        $average = $completedCount > 0
            ? $revenue['total'] / $completedCount
            : 0;

        return [

            'total' => $revenue['total'],

            'service_revenue' => $revenue['service_revenue'],

            'tips' => $revenue['tips'],

            'paid' => $revenue['paid'],

            'partial' => $revenue['partial'],

            'pending' => $revenue['pending'],

            'average' => (float) $average,

            'count' => $completedCount,
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | CLIENTS
    |--------------------------------------------------------------------------
    */

    public function clients(
        Organization $organization,
        Branch $branch,
        array $filters = []
    ): array {

        $query = $this->appointmentsQuery(
            $organization,
            $branch,
            $filters
        );

        return [

            'total' => (clone $query)
                ->distinct('client_id')
                ->count('client_id'),

        ];
    }


    /*
    |--------------------------------------------------------------------------
    | SERVICES
    |--------------------------------------------------------------------------
    */

    public function services(
        Organization $organization,
        Branch $branch,
        array $filters = []
    ) {

        return $this->appointmentsQuery(
            $organization,
            $branch,
            $filters
        )
            ->selectRaw('
    branch_service_variant_id,

    COUNT(*) as appointments_count,

    SUM(
        CASE
            WHEN status = "completed"
                AND payment_status = "paid"
                THEN COALESCE(final_price, 0)

            ELSE 0
        END
    ) as service_revenue,

    SUM(
        CASE
            WHEN status = "completed"
                AND payment_status = "paid"
                THEN COALESCE(tip_amount, 0)

            ELSE 0
        END
    ) as tips,

    SUM(
        CASE
            WHEN payment_status = "partial"
                THEN COALESCE(deposit_amount, 0)

            ELSE 0
        END
    ) as deposits_received,

    SUM(
        CASE
            WHEN status = "completed"
                AND payment_status = "paid"
                THEN
                    COALESCE(final_price, 0)
                    + COALESCE(tip_amount, 0)

            WHEN payment_status = "partial"
                THEN COALESCE(deposit_amount, 0)

            ELSE 0
        END
    ) as revenue
')
            ->groupBy(
                'branch_service_variant_id'
            )
            ->orderByDesc(
                'appointments_count'
            )
            ->get();
    }


    /*
    |--------------------------------------------------------------------------
    | BRANCHES
    |--------------------------------------------------------------------------
    */

    public function branches(
        Organization $organization,
        Branch $branch,
        array $filters = []
    ) {

        /*
        |--------------------------------------------------------------------------
        | V1
        |--------------------------------------------------------------------------
        |
        | Aunque existe este endpoint, actualmente estamos
        | trabajando únicamente con la sucursal activa.
        |
        */

        return $this->appointmentsQuery(
            $organization,
            $branch,
            $filters
        )
            ->selectRaw('
    branch_id,

    COUNT(*) as appointments_count,

    SUM(
        CASE
            WHEN status = "completed"
                AND payment_status = "paid"
                THEN COALESCE(final_price, 0)

            ELSE 0
        END
    ) as service_revenue,

    SUM(
        CASE
            WHEN status = "completed"
                AND payment_status = "paid"
                THEN COALESCE(tip_amount, 0)

            ELSE 0
        END
    ) as tips,

    SUM(
        CASE
            WHEN payment_status = "partial"
                THEN COALESCE(deposit_amount, 0)

            ELSE 0
        END
    ) as deposits_received,

    SUM(
        CASE
            WHEN status = "completed"
                AND payment_status = "paid"
                THEN
                    COALESCE(final_price, 0)
                    + COALESCE(tip_amount, 0)

            WHEN payment_status = "partial"
                THEN COALESCE(deposit_amount, 0)

            ELSE 0
        END
    ) as revenue
')
            ->groupBy(
                'branch_id'
            )
            ->orderByDesc(
                'appointments_count'
            )
            ->get();
    }
}
