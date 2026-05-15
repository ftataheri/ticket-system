<?php

namespace App\Jobs;

use Throwable;
use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use App\Services\FakeWebservice;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Log;

class SendTicketToWebserviceJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 5;

    public function backoff(): array
    {
        return [3600];
    }

    public function __construct(
        public Ticket $ticket
    ) {}

    public function handle(FakeWebservice $webservice): void
    {
        $success = $webservice->send();

        if (! $success) {

            Log::error('Ticket send failed', [
                'ticket_id' => $this->ticket->id,
            ]);

            throw new \Exception('Webservice failed');
        }

        $this->ticket->update([
            'status' => \App\Enums\TicketStatus::APPROVED_BY_LEVEL_2->value,
        ]);

        Log::info('Ticket sent successfully', [
            'ticket_id' => $this->ticket->id,
        ]);
    }
}
