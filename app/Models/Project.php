<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Project extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'image',
        'sector',
        'location',
        'status_label',
        'client',
        'partners',
        'duration',
        'budget',
        'currency',
        'highlights',
        'outcomes',
        'gallery',
        'start_date',
        'end_date',
        'order',
        'featured',
        'status',
    ];

    protected $casts = [
        'highlights' => 'array',
        'outcomes'   => 'array',
        'gallery'    => 'array',
        'start_date' => 'date',
        'end_date'   => 'date',
        'featured'   => 'boolean',
        'status'     => 'boolean',
        'budget'     => 'float',
    ];

    /** Always include these computed attributes in JSON output */
    protected $appends = ['image_url', 'gallery_urls'];

    public function getImageUrlAttribute()
    {
        if (!$this->image) return null;
        if (filter_var($this->image, FILTER_VALIDATE_URL)) return $this->image;
        return asset('storage/' . $this->image);
    }

    public function getGalleryUrlsAttribute(): array
    {
        return collect($this->gallery ?? [])->map(function ($g) {
            return filter_var($g, FILTER_VALIDATE_URL) ? $g : asset('storage/' . $g);
        })->all();
    }

    public function scopeActive($q)
    {
        return $q->where('status', true);
    }
    public function scopeOrdered($q)
    {
        return $q->orderBy('order');
    }
    public function scopeFeatured($q)
    {
        return $q->where('featured', true);
    }

    public static function boot()
    {
        parent::boot();
        static::creating(function ($p) {
            if (empty($p->slug)) $p->slug = Str::slug($p->title);
        });
    }

    public static function getSectors(): array
    {
        return self::distinct()->pluck('sector')->filter()->values()->toArray();
    }
}
