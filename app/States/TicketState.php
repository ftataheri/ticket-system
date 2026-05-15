<?php

namespace App\States;

use App\Models\Ticket;

abstract class TicketState
{
    abstract public function approve(Ticket $ticket);

    abstract public function reject(Ticket $ticket, string $reason);
}
