<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Shift extends Model
{
    use HasFactory;

    public const TYPES = ['Matin', 'Apres-midi', 'Nuit', 'Repos'];

    public const TYPE_LABELS = [
        'Matin' => 'Matin',
        'Apres-midi' => 'Après-midi',
        'Nuit' => 'Nuit',
        'Repos' => 'Repos',
    ];

    protected $fillable = [
        'employee_id', 'date', 'start_time', 'end_time', 'type', 'location', 'notes',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPE_LABELS[$this->type] ?? $this->type;
    }

    public function scopeBetween(Builder $query, string $start, string $end): Builder
    {
        return $query->whereBetween('date', [$start, $end]);
    }
}
