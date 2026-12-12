<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    use HasFactory;

    public const STATUSES = ['present', 'absent', 'retard', 'conge', 'teletravail'];

    public const STATUS_LABELS = [
        'present' => 'Présent',
        'absent' => 'Absent',
        'retard' => 'Retard',
        'conge' => 'Congé',
        'teletravail' => 'Télétravail',
    ];

    protected $fillable = [
        'employee_id', 'date', 'check_in', 'check_out', 'status', 'notes',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function getWorkedHoursAttribute(): ?string
    {
        if (! $this->check_in || ! $this->check_out) {
            return null;
        }

        $in = strtotime((string) $this->check_in);
        $out = strtotime((string) $this->check_out);

        if ($out <= $in) {
            return null;
        }

        $minutes = (int) round(($out - $in) / 60);

        return sprintf('%dh%02d', intdiv($minutes, 60), $minutes % 60);
    }

    public function scopeForMonth(Builder $query, string $month): Builder
    {
        return $query->where('date', 'like', $month.'%');
    }
}
