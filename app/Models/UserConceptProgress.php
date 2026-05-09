<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $tenant_id
 * @property int $user_id
 * @property int $concept_id
 * @property string $status
 * @property float $mastery_score
 * @property \Illuminate\Support\Carbon|null $last_reviewed_at
 */
class UserConceptProgress extends Model
{
    /** @use HasFactory<\Database\Factories\UserConceptProgressFactory> */
    use HasFactory, BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'user_id',
        'concept_id',
        'status',
        'mastery_score',
        'last_reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'mastery_score'   => 'decimal:2',
            'last_reviewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function concept(): BelongsTo
    {
        return $this->belongsTo(Concept::class);
    }
}
