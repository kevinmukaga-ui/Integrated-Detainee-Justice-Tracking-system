<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Detainee extends Model
{
    use HasFactory;

    protected $fillable = [
        'prison_number',
        'national_id_nin',
        'first_name',
        'last_name',
        'other_names',
        'gender',
        'date_of_birth',
        'nationality',
        'district_of_origin',
        'next_of_kin_name',
        'next_of_kin_phone',
        'admission_date',
        'remand_start_date',
        'station_id',
        'cell_block',
        'custody_status',
        'special_category',
        'health_notes',
        'photo_path',
        'biometric_reference',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'admission_date' => 'date',
            'remand_start_date' => 'date',
            'date_of_birth' => 'date',
        ];
    }

    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function courtCases(): BelongsToMany
    {
        return $this->belongsToMany(CourtCase::class, 'case_detainees')
            ->withPivot(['plea', 'remand_warrant_number', 'remand_date', 'remand_expiry_review_date'])
            ->withTimestamps();
    }

    public function courtAppearances(): HasMany
    {
        return $this->hasMany(CourtAppearance::class)->orderBy('appearance_date', 'desc');
    }

    public function transfers(): HasMany
    {
        return $this->hasMany(Transfer::class)->orderBy('transfer_date', 'desc');
    }

    public function releaseRecord(): HasOne
    {
        return $this->hasOne(Release::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->other_names} {$this->last_name}");
    }

    public function getDaysOnRemandAttribute(): int
    {
        if ($this->custody_status !== 'Remand' || !$this->remand_start_date) {
            return 0;
        }

        return (int) $this->remand_start_date->diffInDays(Carbon::now());
    }

    public function isCapitalOffense(): bool
    {
        return $this->courtCases()->where('offense_category', 'Capital')->exists();
    }

    /**
     * Constitutional Remand Status per Article 23(6) of Uganda Constitution
     */
    public function getRemandAlertLevelAttribute(): array
    {
        if ($this->custody_status !== 'Remand') {
            return [
                'status' => 'Not On Remand',
                'class' => 'badge-neutral',
                'level' => 'none',
                'limit' => 0,
            ];
        }

        $days = $this->days_on_remand;
        $isCapital = $this->isCapitalOffense();
        $limit = $isCapital ? 180 : 60;

        if ($days >= $limit) {
            return [
                'status' => "Overdue ({$days}d / max {$limit}d)",
                'class' => 'badge-danger',
                'level' => 'overdue',
                'limit' => $limit,
                'message' => 'Exceeded constitutional remand threshold before mandatory bail consideration.',
            ];
        }

        if ($isCapital && $days >= 120) {
            return [
                'status' => "Critical ({$days}d / 180d)",
                'class' => 'badge-warning',
                'level' => 'critical',
                'limit' => $limit,
                'message' => 'Approaching 180-day constitutional limit for capital committal.',
            ];
        }

        if (!$isCapital && $days >= 45) {
            return [
                'status' => "Warning ({$days}d / 60d)",
                'class' => 'badge-warning',
                'level' => 'warning',
                'limit' => $limit,
                'message' => 'Approaching 60-day non-capital remand threshold.',
            ];
        }

        return [
            'status' => "Within Limits ({$days}d / {$limit}d)",
            'class' => 'badge-success',
            'level' => 'normal',
            'limit' => $limit,
            'message' => 'Currently within statutory remand timelines.',
        ];
    }
}
