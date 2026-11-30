<?php

namespace App\Http\Controllers;

use App\Models\{Ticket, Category};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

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

    private function rules(bool $updating = false): array
    {
        $rules = [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'min:5', 'max:120'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'priority' => ['required', 'in:low,medium,high'],
        ];

        if ($updating) {
            $rules['status'] = ['required', 'in:open,in_progress,resolved'];
        }

        return $rules;
    }

    private function messages(): array
    {
        return [
            'title.required' => 'Judul tiket wajib diisi.',
            'title.min' => 'Judul tiket minimal :min karakter.',
            'title.max' => 'Judul tiket maksimal :max karakter.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.integer' => 'Kategori yang dipilih tidak valid.',
            'category_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
            'description.required' => 'Deskripsi masalah wajib diisi.',
            'description.min' => 'Deskripsi minimal :min karakter agar masalah jelas.',
            'description.max' => 'Deskripsi maksimal :max karakter.',
            'priority.required' => 'Prioritas wajib dipilih.',
            'priority.in' => 'Prioritas hanya boleh low, medium, atau high.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status hanya boleh open, in_progress, atau resolved.',
        ];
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
