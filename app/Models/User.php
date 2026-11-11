<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'station_id',
        'badge_number',
        'phone_number',
        'institution',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class);
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    // Role helper methods
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isRecordsOfficer(): bool
    {
        return $this->role === 'records_officer';
    }

    public function isCourtLiaison(): bool
    {
        return $this->role === 'court_liaison';
    }

    public function isItOfficer(): bool
    {
        return $this->role === 'it_officer';
    }

    public function isCourtRegistry(): bool
    {
        return $this->role === 'court_registry';
    }

    public function isStateAttorney(): bool
    {
        return $this->role === 'state_attorney';
    }

    public function isLegalAid(): bool
    {
        return $this->role === 'legal_aid';
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'admin' => 'Prison Administrator',
            'records_officer' => 'Records & Admission Officer',
            'court_liaison' => 'Court Liaison & Escort Officer',
            'it_officer' => 'ICT & PMIS Officer',
            'court_registry' => 'Judiciary / Court Registry',
            'state_attorney' => 'ODPP / State Attorney',
            'legal_aid' => 'Legal Aid Provider',
            default => ucfirst(str_replace('_', ' ', $this->role)),
        };
    }
}
