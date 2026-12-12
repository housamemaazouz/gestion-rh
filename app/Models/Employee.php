<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class Employee extends Model
{
    use HasFactory;

    public const CONTRACT_TYPES = ['CDI', 'CDD', 'Stage', 'Interim'];

    public const STATUSES = [
        'actif' => 'Actif',
        'inactif' => 'Inactif',
        'suspendu' => 'Suspendu',
    ];

    protected $fillable = [
        'matricule', 'first_name', 'last_name', 'email', 'phone', 'position',
        'department_id', 'contract_type', 'hire_date', 'end_date', 'status',
        'annual_leave_days', 'salary', 'birth_date', 'address', 'photo_path', 'notes',
    ];

    protected $casts = [
        'hire_date' => 'date',
        'end_date' => 'date',
        'birth_date' => 'date',
        'salary' => 'decimal:2',
        'annual_leave_days' => 'integer',
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function shifts(): HasMany
    {
        return $this->hasMany(Shift::class);
    }

    public function leaveRequests(): HasMany
    {
        return $this->hasMany(LeaveRequest::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }

    public function getInitialsAttribute(): string
    {
        $first = mb_substr((string) $this->first_name, 0, 1);
        $last = mb_substr((string) $this->last_name, 0, 1);

        return mb_strtoupper($first.$last);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo_path ? Storage::disk('public')->url($this->photo_path) : null;
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'actif');
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        $like = '%'.str_replace(['%', '_'], ['\%', '\_'], trim($term)).'%';

        return $query->where(function (Builder $q) use ($like) {
            $q->where('first_name', 'like', $like)
                ->orWhere('last_name', 'like', $like)
                ->orWhere('matricule', 'like', $like)
                ->orWhere('position', 'like', $like)
                ->orWhere('email', 'like', $like);
        });
    }

    /**
     * Solde de congés payés pour une année donnée.
     */
    public function leaveBalance(?int $year = null): array
    {
        $year = $year ?: (int) now()->year;

        $approved = $this->leaveRequests()
            ->where('type', 'Conge annuel')
            ->where('status', 'approuve')
            ->whereYear('start_date', $year)
            ->sum('days');

        $pending = $this->leaveRequests()
            ->where('type', 'Conge annuel')
            ->where('status', 'en_attente')
            ->whereYear('start_date', $year)
            ->sum('days');

        $allowance = (int) $this->annual_leave_days;

        return [
            'year' => $year,
            'allowance' => $allowance,
            'used' => (int) $approved,
            'pending' => (int) $pending,
            'remaining' => max(0, $allowance - (int) $approved - (int) $pending),
        ];
    }

    public function isOnLeaveOn(?Carbon $date = null): bool
    {
        $date = $date ?: Carbon::today();

        return $this->leaveRequests()
            ->where('status', 'approuve')
            ->whereDate('start_date', '<=', $date->toDateString())
            ->whereDate('end_date', '>=', $date->toDateString())
            ->exists();
    }

    public function currentLeave(?Carbon $date = null)
    {
        $date = $date ?: Carbon::today();

        return $this->leaveRequests()
            ->where('status', 'approuve')
            ->whereDate('start_date', '<=', $date->toDateString())
            ->whereDate('end_date', '>=', $date->toDateString())
            ->first();
    }
}
