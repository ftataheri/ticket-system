<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Ticket;
use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\States\TicketStateManager;
use App\Jobs\SendTicketToWebserviceJob;

class TicketController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'attachment' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $path = null;

        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('tickets');
        }

        $ticket = Ticket::create([
            'title' => $request->title,
            'description' => $request->description,
            'attachment' => $path,
            'status' => TicketStatus::PENDING,
            'user_id' => Auth::id(),
        ]);

        return response()->json([
            'message' => 'Ticket created successfully',
            'ticket' => $ticket,
        ]);
    }
    public function index()
    {
        $user = Auth::user();

        if ($user->role->value === 'admin_level_1') {

            return Ticket::where('status', TicketStatus::PENDING)->get();
        }

        if ($user->role->value === 'admin_level_2') {

            return Ticket::where('status', TicketStatus::APPROVED_BY_LEVEL_1)->get();
        }

        return Ticket::where('user_id', $user->id)->latest()->get();
    }
    public function approve(Ticket $ticket)
    {
        $state = TicketStateManager::resolve($ticket);

        $state->approve($ticket);

        if (Auth::user()->role === UserRole::ADMIN_LEVEL_2) {

            SendTicketToWebserviceJob::dispatch($ticket);
        }

        return response()->json([
            'message' => 'Ticket approved successfully',
            'ticket' => $ticket,
        ]);
    }
    public function reject(Request $request, Ticket $ticket)
    {
        $request->validate([
            'reason' => 'required|string',
        ]);

        $state = TicketStateManager::resolve($ticket);

        $state->reject($ticket, $request->reason);

        return response()->json([
            'message' => 'Ticket rejected successfully',
            'ticket' => $ticket,
        ]);
    }
}
