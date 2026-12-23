<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class TeamMember extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'position',
        'bio',
        'image',
        'facebook',
        'twitter',
        'instagram',
        'linkedin',
        'order',
        'status',
    ];

    protected $casts = [
        'order'  => 'integer',
        // If your `status` column is a string such as 'active'/'inactive',
        // remove this cast and change scopeActive() below accordingly.
        'status' => 'boolean',
    ];

    /** Added to JSON output so the frontend can use a ready-made URL. */
    protected $appends = ['image_url'];

    /** Only members that should appear on the public site. */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', true);
    }

    /** Display order: lowest `order` first, then newest. */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('order')->orderByDesc('id');
    }

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }

        if (preg_match('#^https?://#i', $this->image)) {
            return $this->image;
        }

        return Storage::disk('public')->url($this->image);
    }
}
