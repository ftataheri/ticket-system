<?php

namespace App\States;

use App\Models\Ticket;
use App\Enums\TicketStatus;

class TicketStateManager
{
    public static function resolve(Ticket $ticket): TicketState
    {
        return match ($ticket->status) {

            TicketStatus::PENDING =>
                new PendingState(),

            TicketStatus::APPROVED_BY_LEVEL_1 =>
                new ApprovedByLevel1State(),

            default =>
                throw new \Exception('Invalid ticket state'),
        };
    }
}