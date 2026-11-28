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
     * The attributes that are mass assignable.
     *
     * Note: reporter_nik is intentionally unencrypted in v1
     * to demonstrate plaintext sensitive data exposure prior to v2 hardening.
     *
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
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'incident_date' => 'date',
        ];
    }

    /**
     * The citizen who submitted this report.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Chronological verification and status history for this report.
     */
    public function histories(): HasMany
    {
        return $this->hasMany(ReportHistory::class);
    }
}