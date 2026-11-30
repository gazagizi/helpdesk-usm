<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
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

        // Jembatan sementara sebelum login (pertemuan 6): pemilik ditetapkan ke Alya.
        $data['user_id'] = User::where('email', 'alya@example.test')
            ->firstOrFail()->id;
        $data['status'] = 'open';

        $ticket = Ticket::create($data);

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Tiket berhasil dibuat.');
    }

    public function show(Ticket $ticket)
    {
        $ticket->load('category');

        return view('tickets.show', compact('ticket'));
    }

    public function edit(Ticket $ticket)
    {
        $categories = Category::orderBy('name')->get();

        return view('tickets.edit', compact('ticket', 'categories'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $data = $request->validate($this->rules(true), $this->messages());
        $ticket->update($data);

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Tiket diperbarui.');
    }

    public function destroy(Ticket $ticket)
    {
        $ticket->delete();

        return redirect()->route('tickets.index')
            ->with('success', 'Tiket dihapus.');
    }
}
