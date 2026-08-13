<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Los atributos que se pueden asignar masivamente.
     */
    protected $fillable = [

        /*
        |--------------------------------------------------------------------------
        | Identidad
        |--------------------------------------------------------------------------
        */

        'name',
        'username',
        'first_name',
        'last_name',
        'job_title',
        'avatar_url',
        'email',
        'phone',

        /*
        |--------------------------------------------------------------------------
        | Seguridad
        |--------------------------------------------------------------------------
        */

        'password',
        'status',
        'is_super_admin',
        'last_login_at',
        'email_verified_at',
        'last_verification_sent_at',

        /*
        |--------------------------------------------------------------------------
        | Preferencias
        |--------------------------------------------------------------------------
        */

        'language',
        'timezone',
        'date_format',
        'time_format',
        'theme',

        /*
        |--------------------------------------------------------------------------
        | Dirección
        |--------------------------------------------------------------------------
        */

        'address',

        /*
        |--------------------------------------------------------------------------
        | Legal
        |--------------------------------------------------------------------------
        */

        'accepted_terms',
        'accepted_terms_at',
        'accepted_terms_ip',
        'legal_version',

        /*
        |--------------------------------------------------------------------------
        | Marketing
        |--------------------------------------------------------------------------
        */

        'accept_marketing',
        'accept_marketing_at',
        'accept_marketing_ip',

    ];

    /**
     * Los atributos que deben ocultarse en serialización.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casts de atributos.
     */
    protected $casts = [

        'password' => 'hashed',

        'email_verified_at' => 'datetime',
        'last_verification_sent_at' => 'datetime',
        'last_login_at' => 'datetime',

        'accepted_terms_at' => 'datetime',
        'accept_marketing_at' => 'datetime',

        'accepted_terms' => 'boolean',
        'accept_marketing' => 'boolean',

        'phone' => 'array',
        'address' => 'array',

    ];

    /**
     *  Generar name automáticamente
     */
    protected static function booted()
    {
        static::creating(function ($user) {
            // Si no viene name, lo generamos automáticamente
            if (empty($user->name)) {
                $user->name = trim("{$user->first_name} {$user->last_name}");
            }
        });

        static::updating(function ($user) {
            // Si cambian nombres, actualizamos name también
            if ($user->isDirty(['first_name', 'last_name'])) {
                $user->name = trim("{$user->first_name} {$user->last_name}");
            }
        });
    }

    /**
     *  Relación con roles del usuario
     */

    // rombi verificar como jalaba esa funcion
    /*public function subsystemRoles()
    {
        return $this->hasMany(UserSubsystemRole::class);
    }*/


    /****************************************** */
    public function organizations()
    {
        return $this->belongsToMany(Organization::class, 'organization_users')
            ->withPivot(['status', 'invited_at', 'joined_at'])
            ->withTimestamps();
    }

    /*public function currentOrganization()
    {
        return $this->organizations()
            ->wherePivot('status', 'active')
            ->first();
    }*/

    public function currentOrganization()
    {
        throw new \Exception(
            'currentOrganization() is deprecated. Use middleware context.'
        );
    }

    public function organizationById($organizationId)
    {
        return $this->organizations()
            ->where('organizations.id', $organizationId)
            ->wherePivot('status', 'active')
            ->first();
    }

    public function sessions()
    {
        return $this->hasMany(UserSession::class);
    }

    public function clientNotes()
    {
        return $this->hasMany(ClientNote::class, 'author_id');
    }

    public function staff()
    {
        return $this->hasOne(StaffMember::class);
    }

    public function branchAccess()
    {
        return $this->hasMany(BranchUserAccess::class);
    }

    public function supportTickets()
    {
        return $this->hasMany(
            SupportTicket::class
        );
    }

    public function supportMessages()
    {
        return $this->hasMany(
            SupportMessage::class
        );
    }

    // Para reestablecer contraseña
    public function sendPasswordResetNotification($token): void
    {
        app(\App\Services\PasswordResetNotificationService::class)
            ->send($this, $token);
    }
}
