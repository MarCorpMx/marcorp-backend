<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SupportMessage extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [

        'support_ticket_id',

        'user_id',

        'is_staff',

        'message',

        'read_at',

    ];

    protected $casts = [

        'is_staff' => 'boolean',

        'read_at' => 'datetime',

    ];

    public function ticket()
    {
        return $this->belongsTo(
            SupportTicket::class,
            'support_ticket_id'
        );
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
