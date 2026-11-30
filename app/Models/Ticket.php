<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    // Label tampilan saja; nilai di database tetap open/in_progress/resolved.
    public const STATUS_LABELS = [
        'open' => 'Terbuka',
        'in_progress' => 'Sedang diproses',
        'resolved' => 'Selesai',
    ];

    protected $fillable = [
        'user_id', 'category_id', 'title',
        'description', 'priority', 'status',
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function category() { return $this->belongsTo(Category::class); }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }
}
