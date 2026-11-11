<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourtCase extends Model
{
    use HasFactory;

    protected $fillable = [
        'case_number',
        'police_file_number',
        'court_name',
        'presiding_officer',
        'offense_category',
        'charge_title',
        'charge_particulars',
        'prosecution_station',
        'prosecutor_name',
        'defense_counsel',
        'has_legal_aid',
        'filing_date',
        'case_status',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'filing_date' => 'date',
            'has_legal_aid' => 'boolean',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function detainees(): BelongsToMany
    {
        return $this->belongsToMany(Detainee::class, 'case_detainees')
            ->withPivot(['plea', 'remand_warrant_number', 'remand_date', 'remand_expiry_review_date'])
            ->withTimestamps();
    }

    public function courtAppearances(): HasMany
    {
        return $this->hasMany(CourtAppearance::class)->orderBy('appearance_date', 'desc');
    }

    public function nextScheduledAppearance()
    {
        return $this->courtAppearances()
            ->where('appearance_date', '>=', now()->toDateString())
            ->where('appearance_status', 'Scheduled')
            ->orderBy('appearance_date', 'asc')
            ->first();
    }
}
