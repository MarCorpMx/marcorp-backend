<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SupportTicket extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [

        'organization_id',

        'user_id',

        'ticket_number',

        'ticket_code',

        'subject',

        'category',

        'status',

        'priority',

        'assigned_user_id',

        'last_message_at',

        'last_message_is_staff',

        'first_response_at',

        'resolved_at',

        'closed_at',

    ];

    protected $casts = [

        'last_message_at' => 'datetime',

        'last_message_is_staff' => 'boolean',
        
        'first_response_at' => 'datetime',

        'resolved_at' => 'datetime',

        'closed_at' => 'datetime',

    ];


    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function creator()
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }

    public function assignedUser()
    {
        return $this->belongsTo(
            User::class,
            'assigned_user_id'
        );
    }

    public function messages()
    {
        return $this->hasMany(
            SupportMessage::class
        );
    }

    public function lastMessage()
    {
        return $this->hasOne(
            SupportMessage::class
        )->latestOfMany();
    }
}
