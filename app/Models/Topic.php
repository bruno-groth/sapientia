<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $tenant_id
 * @property int $subdomain_id
 * @property string $name
 * @property string|null $description
 * @property int $order
 * @property bool $is_skipped
 */
class Topic extends Model
{
    use HasFactory, SoftDeletes, BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'subdomain_id',
        'name',
        'description',
        'order',
        'is_skipped',
    ];

    protected $casts = [
        'order'      => 'integer',
        'is_skipped' => 'boolean',
    ];

    public function subdomain(): BelongsTo
    {
        return $this->belongsTo(Subdomain::class);
    }

    public function concepts(): HasMany
    {
        return $this->hasMany(Concept::class)->orderBy('order');
    }
}
