<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InteropLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'external_system',
        'direction',
        'event_type',
        'reference_number',
        'payload',
        'status',
        'response_message',
        'user_id',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
