<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GalleryItem extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'image',
        'category',
        'location',
        'taken_at',
        'order',
        'status',
    ];

    protected $casts = [
        'taken_at' => 'date',
        'status'   => 'boolean',
    ];

    /** Always include the computed image_url in JSON responses */
    protected $appends = ['image_url'];

    public function getImageUrlAttribute()
    {
        if (!$this->image) return null;
        if (filter_var($this->image, FILTER_VALIDATE_URL)) return $this->image;
        return asset('storage/' . $this->image);
    }

    public function scopeActive($q)
    {
        return $q->where('status', true);
    }

    public function scopeOrdered($q)
    {
        return $q->orderBy('order');
    }

    public static function getCategories(): array
    {
        return self::distinct()->pluck('category')->filter()->values()->toArray();
    }
}
