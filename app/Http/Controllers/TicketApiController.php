<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ValidatesTickets;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TicketApiController extends Controller
{
    use ValidatesTickets;

    // Serializer eksplisit: hanya field ini yang keluar, data pengguna tidak ikut.
    private function item(Ticket $ticket): array
    {
        return [
            'id' => $ticket->id, 'title' => $ticket->title,
            'description' => $ticket->description,
            'priority' => $ticket->priority, 'status' => $ticket->status,
            'category_id' => $ticket->category_id,
            'category' => $ticket->category->name,
        ];
    }

    public function index(Request $request)
    {
        $f = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', 'in:open,in_progress,resolved'],
            'priority' => ['nullable', 'in:low,medium,high'],
        ], [
            'status.in' => 'Status hanya boleh open, in_progress, atau resolved.',
            'priority.in' => 'Prioritas hanya boleh low, medium, atau high.',
        ]);

        $q = trim($f['q'] ?? '');

        $tickets = $request->user()->tickets()->with('category')
            // Cari di judul ATAU deskripsi. orWhere dikelompokkan di dalam closure agar
            // menjadi (title LIKE ? OR description LIKE ?) dan tidak melewati scope pemilik.
            ->when($q !== '', fn ($query) =>
                $query->where(fn ($sub) => $sub
                    ->where('title', 'like', '%'.$q.'%')
                    ->orWhere('description', 'like', '%'.$q.'%')))
            ->when($f['status'] ?? null, fn ($query, $s) => $query->where('status', $s))
            ->when($f['priority'] ?? null, fn ($query, $p) => $query->where('priority', $p))
            ->latest()
            ->orderByDesc('id') // urutan cadangan, sama seperti halaman web
            ->paginate(10)->withQueryString();

        return response()->json([
            'data' => $tickets->getCollection()->map(fn ($t) => $this->item($t))->values(),
            'meta' => [
                'current_page' => $tickets->currentPage(),
                'last_page' => $tickets->lastPage(),
                'total' => $tickets->total(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());
        $data['status'] = 'open';

        $ticket = $request->user()->tickets()->create($data);
        $ticket->load('category');

        return response()->json(['data' => $this->item($ticket)], 201);
    }

    public function show(Ticket $ticket)
    {
        Gate::authorize('manage-ticket', $ticket);
        $ticket->load('category');

        return response()->json(['data' => $this->item($ticket)]);
    }
}
