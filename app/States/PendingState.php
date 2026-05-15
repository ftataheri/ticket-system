<?php

namespace App\States;

use App\Models\Ticket;
use App\Enums\TicketStatus;

class PendingState extends TicketState
{
    public function approve(Ticket $ticket)
    {
        $ticket->update([
            'status' => TicketStatus::APPROVED_BY_LEVEL_1,
        ]);
    }

    public function reject(Ticket $ticket, string $reason)
    {
        $ticket->update([
            'status' => TicketStatus::REJECTED_BY_LEVEL_1,
            'rejection_reason' => $reason,
        ]);
    }
}
