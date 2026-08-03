<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;


class Branch extends Model
{

    use SoftDeletes;

    protected $fillable = [
        'organization_id',
        'created_by',
        'updated_by',
        'blocked_by',
        'deleted_by',

        'name',
        'tagline',
        'description',
        'slug',
        'reference_prefix',
        'is_active',
        'is_primary',
        'locked_by_plan',

        'is_blocked',
        'blocked_reason',
        'blocked_at',

        // contacto
        'phone',
        'whatsapp_phone',
        'email',
        'website',
        'social_links',

        'show_phone',
        'show_email',
        'show_website',
        'show_whatsapp',
        'show_social_links',
        'show_address',

        // ubicación
        'country',
        'state',
        'city',
        'zip_code',
        'address',
        'latitude',
        'longitude',

        // branding
        'theme_key',
        'primary_color',
        'secondary_color',
        'logo_url',
        'white_label',

        // dominio
        'primary_domain',
        'domains',
        'force_https',

        // sistema
        'timezone',
        'metadata',
    ];

    protected $casts = [
        'phone'    => 'array',
        'whatsapp_phone' => 'array',
        'social_links' => 'array',

        'show_phone' => 'boolean',
        'show_email' => 'boolean',
        'show_website' => 'boolean',
        'show_whatsapp' => 'boolean',
        'show_social_links' => 'boolean',
        'show_address' => 'boolean',

        'domains'  => 'array',
        'metadata' => 'array',

        'latitude' => 'float',
        'longitude' => 'float',

        'is_active'   => 'boolean',
        'is_primary'  => 'boolean',
        'locked_by_plan'  => 'boolean',
        'white_label' => 'boolean',
        'force_https' => 'boolean',

        'is_blocked' => 'boolean',
        'blocked_at' => 'date'
    ];

    /*
    |--------------------------------------------------------------------------
    | RELACIONES
    |--------------------------------------------------------------------------
    */

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function staff()
    {
        return $this->belongsToMany(
            StaffMember::class,
            'branch_staff',
            'branch_id',
            'staff_member_id'
        )->withTimestamps();
    }

    public function services()
    {
        return $this->hasMany(
            BranchService::class,
            'branch_id'
        );
    }

    public function serviceVariants()
    {
        return $this->hasMany(
            BranchServiceVariant::class,
            'branch_id'
        );
    }

    public function clientBranches()
    {
        return $this->hasMany(ClientBranch::class);
    }

    public function clients()
    {
        return $this->belongsToMany(
            Client::class,
            'client_branches'
        )
            ->withPivot([
                'first_visit_at',
                'last_visit_at',
                'appointments_count',
                'is_primary',
                'metadata',
            ])
            ->withTimestamps();
    }

    public function appointments()
    {
        return $this->hasMany(
            Appointment::class,
            'branch_id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | FALLBACKS AUTOMÁTICOS
    |--------------------------------------------------------------------------
    */

    public function getPhoneAttribute($value)
    {
        $phone = $value ?? $this->organization?->phone;

        if (is_string($phone)) {
            $decoded = json_decode($phone, true);
            return json_last_error() === JSON_ERROR_NONE ? $decoded : null;
        }

        return $phone;
    }

    public function getEmailAttribute($value)
    {
        return $value ?? $this->organization?->email;
    }

    public function getWebsiteAttribute($value)
    {
        return $value ?? $this->organization?->website;
    }

    public function getAddressAttribute($value)
    {
        return $value ?? $this->organization?->address;
    }

    public function getCityAttribute($value)
    {
        return $value ?? $this->organization?->city;
    }

    public function getStateAttribute($value)
    {
        return $value ?? $this->organization?->state;
    }

    public function getCountryAttribute($value)
    {
        return $value ?? $this->organization?->country;
    }

    public function getZipCodeAttribute($value)
    {
        return $value ?? $this->organization?->zip_code;
    }

    public function getPrimaryColorAttribute($value)
    {
        return $value ?? $this->organization?->primary_color;
    }

    public function getSecondaryColorAttribute($value)
    {
        return $value ?? $this->organization?->secondary_color;
    }

    public function getLogoUrlAttribute($value)
    {
        return $value ?? $this->organization?->logo_url;
    }

    public function getReferencePrefixAttribute($value)
    {
        return $value ?? $this->organization?->reference_prefix;
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    public function primaryPhone()
    {
        return $this->phone[0]['e164Number'] ?? null;
    }

    public function hasCustomPhone()
    {
        return !is_null($this->getRawOriginal('phone'));
    }

    public function displayName()
    {
        return $this->name . ' (' . ($this->city ?? 'N/A') . ')';
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopePrimary($query)
    {
        return $query->where('is_primary', true);
    }

    /*
    |--------------------------------------------------------------------------
    | BOOT
    |--------------------------------------------------------------------------
    */

    protected static function booted()
    {
        static::creating(function ($branch) {

            if (!$branch->slug) {

                if ($branch->is_primary) {
                    $branch->slug = 'principal';
                } else {
                    $branch->slug = Str::slug($branch->name);
                }
            }
        });

        static::saving(function ($branch) {
            if ($branch->is_primary) {
                self::where('organization_id', $branch->organization_id)
                    ->where('id', '!=', $branch->id)
                    ->update(['is_primary' => false]);
            }
        });
    }
}
