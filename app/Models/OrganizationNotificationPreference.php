<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrganizationNotificationPreference extends Model
{
    protected $fillable = [

        'organization_id',
        'type',
        'channel',
        'recipient_type',
        'is_enabled',
        'settings',

    ];


    protected $casts = [

        'is_enabled' => 'boolean',

        'settings' => 'array',

    ];


    public function organization(): BelongsTo
    {
        return $this->belongsTo(
            Organization::class
        );
    }
}
