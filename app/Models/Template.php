<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Template extends Model
{
protected $fillable = ['name', 'category_id', 'demo_slug', 'color_a', 'color_b', 'color_ink', 'is_visible', 'sort_order'];
    protected $casts = ['is_visible' => 'boolean'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function scopeVisibleOrdered($query)
    {
        return $query->where('is_visible', true)->ordered();
    }
}  