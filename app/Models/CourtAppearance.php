<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourtAppearance extends Model
{
    use HasFactory;

    protected $fillable = [
        'court_case_id',
        'detainee_id',
        'appearance_date',
        'appearance_time',
        'hearing_type',
        'appearance_status',
        'courtroom',
        'escort_officer_name',
        'adjournment_reason',
        'next_appearance_date',
        'outcome_notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'appearance_date' => 'date',
            'next_appearance_date' => 'date',
        ];
    }

    public function courtCase(): BelongsTo
    {
        return $this->belongsTo(CourtCase::class);
    }

    public function detainee(): BelongsTo
    {
        return $this->belongsTo(Detainee::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
