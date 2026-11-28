<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Report extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'ticket_code',
        'reporter_nik',
        'reporter_phone',
        'title',
        'category',
        'incident_date',
        'incident_location',
        'description',
        'evidence_path',
        'status',
    ];

    /**
     * Prevent sensitive PII from leaking in JSON/array serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'reporter_nik',
        'reporter_phone',
    ];

    /**
     * Encrypt sensitive reporter PII at rest (A04:2025).
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'incident_date' => 'date',
            'reporter_nik' => 'encrypted',
            'reporter_phone' => 'encrypted',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(ReportHistory::class);
    }
}