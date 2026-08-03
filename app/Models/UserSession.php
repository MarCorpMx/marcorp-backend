<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\PersonalAccessToken;

class UserSession extends Model
{
    protected $fillable = [

        'user_id',

        'personal_access_token_id',

        'device',

        'location',

        'last_activity_at',

        'revoked_at',

    ];

    protected $casts = [

        'device' => 'array',

        'location' => 'array',

        'last_activity_at' => 'datetime',

        'revoked_at' => 'datetime',

    ];

    /*
    |--------------------------------------------------------------------------
    | Relaciones
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function token()
    {
        return $this->belongsTo(
            PersonalAccessToken::class,
            'personal_access_token_id'
        );
    }
}
