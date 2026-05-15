<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\TicketStatus;
use App\Models\User;

class Ticket extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'attachment',
        'status',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'status' => TicketStatus::class,
        ];
    }
    public function user()
    {

        return $this->belongsTo(User::class);
    }
}
