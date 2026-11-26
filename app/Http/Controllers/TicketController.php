<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $tickets = Ticket::with('category')
            ->when($q !== '', fn ($query) =>
                $query->where('title', 'like', '%'.$q.'%'))
            ->latest()
            ->orderByDesc('id') // urutan cadangan: banyak tiket seed punya created_at yang sama
            ->paginate(5)->withQueryString();

        return view('tickets.index', compact('tickets', 'q'));
    }

    public function show(Ticket $ticket)
    {
        $ticket->load('category');

        return view('tickets.show', compact('ticket'));
    }
}
