<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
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

        $tickets = Ticket::with('category')
            ->when($q !== '', fn ($query) =>
                $query->where('title', 'like', '%'.$q.'%'))
            ->when($categoryId, fn ($query, $id) =>
                $query->where('category_id', $id))
            ->latest()
            ->orderByDesc('id') // urutan cadangan: banyak tiket seed punya created_at yang sama
            ->paginate(5)->withQueryString();

        $categories = Category::orderBy('name')->get();
        $selectedCategory = $categoryId ? $categories->firstWhere('id', $categoryId) : null;

        return view('tickets.index', compact('tickets', 'q', 'categories', 'selectedCategory'));
    }

    public function show(Ticket $ticket)
    {
        $ticket->load('category');

        return view('tickets.show', compact('ticket'));
    }
}
