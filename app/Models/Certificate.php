<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Certificate extends Model
{
    use HasFactory;

    public const PURPOSES = [
        'Demarche administrative' => 'Démarche administrative',
        'Ouverture de compte bancaire' => 'Ouverture de compte bancaire',
        'Dossier de location' => 'Dossier de location',
        'Visa' => 'Visa',
        'Nouvel employeur' => 'Nouvel employeur',
        'Autre' => 'Autre',
    ];

    protected $fillable = [
        'employee_id', 'reference', 'issued_on', 'purpose', 'issued_by',
    ];

    protected $casts = [
        'issued_on' => 'date',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function issuedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function getPurposeLabelAttribute(): string
    {
        return self::PURPOSES[$this->purpose] ?? $this->purpose;
    }

    /**
     * Référence unique du type CERT-2026-0007.
     */
    public static function nextReference(?int $year = null): string
    {
        $year = $year ?: (int) now()->year;
        $count = static::whereYear('issued_on', $year)->count() + 1;

        do {
            $reference = sprintf('CERT-%d-%04d', $year, $count);
            $count++;
        } while (static::where('reference', $reference)->exists());

        return $reference;
    }
}
