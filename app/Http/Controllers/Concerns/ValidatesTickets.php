<?php

namespace App\Http\Controllers\Concerns;

/**
 * Aturan validasi dan pesan bahasa Indonesia untuk tiket.
 * Dipakai bersama oleh TicketController (form web) dan TicketApiController (JSON).
 */
trait ValidatesTickets
{
    protected function rules(bool $updating = false): array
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

    protected function messages(): array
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
}
