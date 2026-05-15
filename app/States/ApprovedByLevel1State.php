<?php

namespace App\States;

use App\Enums\TicketStatus;
use App\Models\Ticket;

class ApprovedByLevel1State extends TicketState
{
    public function approve(Ticket $ticket)
    {
        $ticket->update([
            'status' => TicketStatus::APPROVED_BY_LEVEL_2,
        ]);
    }

    public function reject(Ticket $ticket, string $reason)
    {
        $ticket->update([
            'status' => TicketStatus::REJECTED_BY_LEVEL_2,
            'rejection_reason' => $reason,
        ]);
    }
}
