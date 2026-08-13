<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Feature;
use App\Models\Subsystem;

class FeatureSeeder extends Seeder
{
    public function run(): void
    {
    
        /*
        |--------------------------------------------------------------------------
        | SISTEMA: CITAS
        |--------------------------------------------------------------------------
        */

        $subsystems = Subsystem::whereIn('key', ['citas', 'web'])
            ->get()
            ->keyBy('key');

        $citasSubsystemId = $subsystems['citas']->id;

        $citasFeatures = [
            [
                'key' => 'dashboard',
                'name' => 'Dashboard',
                'description' => 'Vista general del sistema',
                'menu_label' => 'Dashboard',
                'menu_route' => '/sistemas/citas/dashboard',
                'menu_icon' => 'LayoutDashboard',
                'is_billable' => false,
                'is_core' => true,
                'sort_order' => 1,
                'show_in_plans' => false,
            ],
            [
                'key' => 'agenda',
                'name' => 'Agenda',
                'description' => 'Gestión de citas y calendario',
                'menu_label' => 'Agenda',
                'menu_route' => '/sistemas/citas/agenda',
                'menu_icon' => 'Calendar',
                'sort_order' => 2,
            ],
            [
                'key' => 'clients',
                'name' => 'Clientes',
                'description' => 'Administración de clientes',
                'menu_label' => 'Clientes',
                'menu_route' => '/sistemas/citas/clientes',
                'menu_icon' => 'UserRound',
                'sort_order' => 3,
            ],
            [
                'key' => 'services',
                'name' => 'Servicios',
                'description' => 'Servicios ofrecidos',
                'menu_label' => 'Servicios',
                'menu_route' => '/sistemas/citas/servicios',
                'menu_icon' => 'Briefcase',
                'sort_order' => 4,
            ],
            [
                'key' => 'booking',
                'name' => 'Agenda online',
                'description' => 'Página pública para reservas y disponibilidad.',
                'menu_label' => 'Agenda online',
                'menu_route' => '/sistemas/citas/reservas-online',
                'menu_icon' => 'Globe',
                'sort_order' => 5,
            ],
            [
                'key' => 'schedule',
                'name' => 'Disponibilidad',
                'description' => 'Configuración de disponibilidad de horarios',
                'menu_label' => 'Disponibilidad',
                'menu_route' => '/sistemas/citas/disponibilidad',
                'menu_icon' => 'Clock',
                'sort_order' => 6,
            ],
            [
                'key' => 'messages',
                'name' => 'Mensajes',
                'description' => 'Configuración de mensajes y notificaciones para tus clientes.',
                'menu_label' => 'Mensajes',
                'menu_route' => '/sistemas/citas/mensajes',
                'menu_icon' => 'Send',
                'sort_order' => 7,
            ],
            [
                'key' => 'reports',
                'name' => 'Reportes',
                'description' => 'Reportes y métricas',
                'menu_label' => 'Reportes',
                'menu_route' => '/sistemas/citas/reportes',
                'menu_icon' => 'BarChart3',
                'sort_order' => 8,
            ],
            [
                'key' => 'team',
                'name' => 'Equipo',
                'description' => 'Gestión de colaboradores',
                'menu_label' => 'Equipo',
                'menu_route' => '/sistemas/citas/equipo',
                'menu_icon' => 'UsersRound',
                'sort_order' => 9,
            ],
            [
                'key' => 'settings',
                'name' => 'Configuración',
                'description' => 'Configuración del sistema',
                'menu_label' => 'Configuración',
                'menu_route' => '/sistemas/citas/configuracion',
                'menu_icon' => 'Settings',
                'is_billable' => false,
                'is_core' => true,
                'sort_order' => 10,
                'show_in_plans' => false,
            ],
            [
                'key' => 'profile',
                'name' => 'Perfil del negocio',
                'description' => 'Información general de tu negocio. Se usa para administración y facturación.',
                'menu_label' => 'Perfil del negocio',
                'menu_route' => '/sistemas/citas/configuracion/perfil',
                'menu_icon' => 'Building2',
                'parent_key' => 'settings',
                'sort_order' => 1,
                'is_billable' => false,
                'show_in_plans' => false,
            ],

            [
                'key' => 'branches',
                'name' => 'Sucursales',
                'description' => 'Administra las ubicaciones físicas de tu negocio. ',
                'menu_label' => 'Sucursales',
                'menu_route' => '/sistemas/citas/configuracion/sucursales',
                'menu_icon' => 'MapPin',
                'parent_key' => 'settings',
                'sort_order' => 2,
            ],

            [
                'key' => 'schedule_config',
                'name' => 'Horario de atención',
                'description' => 'Configura disponibilidad, descansos y políticas.',
                'menu_label' => 'Horario de atención',
                'menu_route' => '/sistemas/citas/configuracion/agenda',
                'menu_icon' => 'Clock',
                'parent_key' => 'settings',
                'sort_order' => 3,
                'is_billable' => false,
                'show_in_plans' => false,
            ],

            [
                'key' => 'payments',
                'name' => 'Pagos y facturación',
                'description' => 'Métodos de pago y configuración fiscal.',
                'menu_label' => 'Pagos',
                'menu_route' => '/sistemas/citas/configuracion/pagos',
                'menu_icon' => 'CreditCard',
                'parent_key' => 'settings',
                'sort_order' => 4,
                'show_in_plans' => false,
            ],

            [
                'key' => 'advanced',
                'name' => 'Avanzado',
                'description' => 'Integraciones, seguridad y opciones técnicas.',
                'menu_label' => 'Avanzado',
                'menu_route' => '/sistemas/citas/configuracion/avanzado',
                'menu_icon' => 'Sliders',
                'parent_key' => 'settings',
                'sort_order' => 5,
                'show_in_plans' => false,
            ],
        ];

        foreach ($citasFeatures as $feature) {
            Feature::updateOrCreate(
                [
                    'subsystem_id' => $citasSubsystemId,
                    'key' => $feature['key'],
                ],
                array_merge($feature, [
                    'subsystem_id' => $citasSubsystemId,
                ])
            );
        }

        /*
        |--------------------------------------------------------------------------
        | SISTEMA: WEB
        |--------------------------------------------------------------------------
        */
        $webSubsystemId = $subsystems['web']->id;;

        $webFeatures = [
            [
                'key' => 'dashboard',
                'name' => 'Dashboard',
                'description' => 'Resumen del sitio web',
                'menu_label' => 'Dashboard',
                'menu_route' => '/sistemas/web/dashboard',
                'menu_icon' => 'LayoutDashboard',
                'is_billable' => false,
                'is_core' => true,
                'sort_order' => 1,
            ],
            [
                'key' => 'pages',
                'name' => 'Páginas',
                'description' => 'Gestión de páginas del sitio',
                'menu_label' => 'Páginas',
                'menu_route' => '/sistemas/web/paginas',
                'menu_icon' => 'FileText',
                'sort_order' => 2,
            ],
            [
                'key' => 'blog',
                'name' => 'Blog',
                'description' => 'Publicaciones y artículos',
                'menu_label' => 'Blog',
                'menu_route' => '/sistemas/web/blog',
                'menu_icon' => 'BookOpen',
                'sort_order' => 3,
            ],
            [
                'key' => 'forms',
                'name' => 'Formularios',
                'description' => 'Formularios de contacto',
                'menu_label' => 'Formularios',
                'menu_route' => '/sistemas/web/formularios',
                'menu_icon' => 'Mail',
                'sort_order' => 4,
            ],
            [
                'key' => 'seo',
                'name' => 'SEO',
                'description' => 'Optimización para buscadores',
                'menu_label' => 'SEO',
                'menu_route' => '/sistemas/web/seo',
                'menu_icon' => 'Search',
                'sort_order' => 5,
            ],
            [
                'key' => 'settings',
                'name' => 'Configuración',
                'description' => 'Configuración del sitio',
                'menu_label' => 'Configuración',
                'menu_route' => '/sistemas/web/configuracion',
                'menu_icon' => 'Settings',
                'is_billable' => false,
                'is_core' => true,
                'sort_order' => 6,
            ],
        ];

        foreach ($webFeatures as $feature) {
            Feature::updateOrCreate(
                [
                    'subsystem_id' => $webSubsystemId,
                    'key' => $feature['key'],
                ],
                array_merge($feature, [
                    'subsystem_id' => $webSubsystemId,
                ])
            );
        }
    }
}
