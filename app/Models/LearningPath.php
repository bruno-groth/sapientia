<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Concerns\BelongsToTenant;

class LearningPath extends Model
{
    use HasFactory, SoftDeletes, BelongsToTenant;

    protected $fillable = ['tenant_id', 'user_id', 'name', 'description', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function items(): HasMany
    {
        return $this->hasMany(LearningPathItem::class)->orderBy('order');
    }
}
