<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganizationFeatureUsage extends Model
{
    protected $fillable = [

        'organization_id',
        'subsystem_id',
        'feature_id',

        'year',
        'month',

        'used',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function subsystem()
    {
        return $this->belongsTo(Subsystem::class);
    }

    public function feature()
    {
        return $this->belongsTo(Feature::class);
    }
}
