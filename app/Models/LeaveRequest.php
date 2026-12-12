<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class LeaveRequest extends Model
{
    use HasFactory;

    public const TYPES = ['Conge annuel', 'Maladie', 'Sans solde', 'Maternite', 'Exceptionnel'];

    public const TYPE_LABELS = [
        'Conge annuel' => 'Congé annuel',
        'Maladie' => 'Maladie',
        'Sans solde' => 'Sans solde',
        'Maternite' => 'Maternité',
        'Exceptionnel' => 'Congé exceptionnel',
    ];

    public const STATUSES = [
        'en_attente' => 'En attente',
        'approuve' => 'Approuvé',
        'refuse' => 'Refusé',
    ];

    protected $fillable = [
        'employee_id', 'type', 'start_date', 'end_date', 'days', 'reason',
        'status', 'decided_by', 'decided_at', 'decision_comment',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'decided_at' => 'datetime',
        'days' => 'integer',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function decidedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'decided_by');
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPE_LABELS[$this->type] ?? $this->type;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'en_attente');
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', 'approuve');
    }

    public function scopeCovering(Builder $query, Carbon $date): Builder
    {
        return $query->whereDate('start_date', '<=', $date->toDateString())
            ->whereDate('end_date', '>=', $date->toDateString());
    }

    /**
     * Nombre de jours calendaires, bornes incluses.
     */
    public static function countDays(string $start, string $end): int
    {
        $from = Carbon::parse($start)->startOfDay();
        $to = Carbon::parse($end)->startOfDay();

        if ($to->lessThan($from)) {
            return 0;
        }

        return $from->diffInDays($to) + 1;
    }
}
