<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Invitation extends Model
{
    protected $fillable = [
        'template_id', 'code', 'names_short', 'data', 'is_active',
        'status', 'buyer_name', 'buyer_phone', 'expires_at',
    ];

    protected $casts = [
        'data'       => 'array',
        'is_active'  => 'boolean',
        'expires_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Invitation $m) {
            $m->manage_token = $m->manage_token ?: Str::random(40);
        });
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class);
    }

    public function rsvps(): HasMany
    {
        return $this->hasMany(Rsvp::class);
    }

    public function guests(): HasMany
    {
        return $this->hasMany(Guest::class);
    }

    /** Draf hasil coba dari landing page (belum dibeli). */
    public function isDraft(): bool
    {
        return $this->status === 'draf';
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draf');
    }
}