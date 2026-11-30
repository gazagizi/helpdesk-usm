<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ValidatesTickets;
use App\Models\{Ticket, Category};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TicketController extends Controller
{
    use ValidatesTickets;

    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
        ], [
            'category_id.integer' => 'Kategori yang dipilih tidak valid.',
            'category_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
        ]);

        $q = trim($filters['q'] ?? '');
        $categoryId = $filters['category_id'] ?? null;

        // Query dasar dimulai dari tiket milik pengguna yang login (scope pemilik),
        // lalu dipakai untuk daftar dan ringkasan.
        $filtered = $request->user()->tickets()
            ->when($q !== '', fn ($query) =>
                $query->where('title', 'like', '%'.$q.'%'))
            ->when($categoryId, fn ($query, $id) =>
                $query->where('category_id', $id));

        $tickets = (clone $filtered)->with('category')
            ->latest()
            ->orderByDesc('id') // urutan cadangan: banyak tiket seed punya created_at yang sama
            ->paginate(5)->withQueryString();

        // Ringkasan per status dari seluruh hasil filter milik pengguna (satu query GROUP BY).
        $summary = (clone $filtered)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $categories = Category::orderBy('name')->get();
        $selectedCategory = $categoryId ? $categories->firstWhere('id', $categoryId) : null;

        return view('tickets.index', compact('tickets', 'q', 'categories', 'selectedCategory', 'summary'));
    }

    public function create()
    {
        $ticket = new Ticket(['priority' => 'medium', 'status' => 'open']);
        $categories = Category::orderBy('name')->get();

        return view('tickets.create', compact('ticket', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());
        $data['status'] = 'open';

        // Pemilik diambil dari session, bukan dari input browser.
        $ticket = $request->user()->tickets()->create($data);

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Tiket berhasil dibuat.');
    }

    public function show(Ticket $ticket)
    {
        Gate::authorize('manage-ticket', $ticket);
        $ticket->load('category');

        return view('tickets.show', compact('ticket'));
    }

    public function edit(Ticket $ticket)
    {
        Gate::authorize('manage-ticket', $ticket);
        $categories = Category::orderBy('name')->get();

        return view('tickets.edit', compact('ticket', 'categories'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        Gate::authorize('manage-ticket', $ticket);
        $ticket->update($request->validate($this->rules(true), $this->messages()));

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Tiket diperbarui.');
    }

    public function destroy(Ticket $ticket)
    {
        Gate::authorize('manage-ticket', $ticket);
        $ticket->delete();

        return redirect()->route('tickets.index')
            ->with('success', 'Tiket dihapus.');
    }
}
