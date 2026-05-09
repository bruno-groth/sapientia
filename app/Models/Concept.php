<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $tenant_id
 * @property int $topic_id
 * @property string $name
 * @property string|null $description
 * @property int $difficulty
 * @property float $weight
 * @property int $order
 * @property bool $is_skipped
 */
class Concept extends Model
{
    use HasFactory, SoftDeletes, BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'topic_id',
        'name',
        'description',
        'difficulty',
        'weight',
        'order',
        'is_skipped',
    ];

    protected $casts = [
        'difficulty'  => 'integer',
        'weight'      => 'decimal:2',
        'order'       => 'integer',
        'is_skipped'  => 'boolean',
    ];

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    public function books(): BelongsToMany
    {
        return $this->belongsToMany(Book::class);
    }

    public function studySessions(): HasMany
    {
        return $this->hasMany(StudySession::class);
    }

    public function userProgress(): HasMany
    {
        return $this->hasMany(UserConceptProgress::class);
    }
}
