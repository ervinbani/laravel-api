<?php

namespace Coderflex\LaravelTicket\Http\Controllers;

use Coderflex\LaravelTicket\Enums\Status;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;

class TicketApiController extends Controller
{
    /**
     * List all tickets with user and categories.
     */
    public function index(): JsonResponse
    {
        $ticketModel = config('laravel_ticket.models.ticket');

        $tickets = $ticketModel::with(['user', 'categories', 'labels'])
            ->orderByDesc('created_at')
            ->get();

        return response()->json($tickets);
    }

    /**
     * Close a single ticket by ID.
     */
    public function close(int $id): JsonResponse
    {
        $ticketModel = config('laravel_ticket.models.ticket');

        $ticket = $ticketModel::findOrFail($id);

        if ($ticket->status === Status::CLOSED->value) {
            return response()->json([
                'message' => 'Ticket is already closed.',
                'ticket' => $ticket,
            ], 422);
        }

        $ticket->close();

        return response()->json([
            'message' => 'Ticket closed successfully.',
            'ticket' => $ticket->fresh(),
        ]);
    }
}
