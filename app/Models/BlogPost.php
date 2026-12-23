<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class BlogPost extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'image',
        'section_title',
        'section_content',
        'published_at',
        'author',
        'order',
        'status',
    ];

    protected $casts = [
        'published_at' => 'date',
        'status'       => 'boolean',
    ];

    /** Always include these in JSON */
    protected $appends = ['image_url', 'comment_count'];

    public function getImageUrlAttribute()
    {
        if (!$this->image) return null;
        if (filter_var($this->image, FILTER_VALIDATE_URL)) return $this->image;
        return asset('storage/' . $this->image);
    }

    public function getCommentCountAttribute(): int
    {
        return $this->comments()->approved()->count();
    }

    public function comments()
    {
        return $this->hasMany(BlogComment::class)->approved()->latestFirst();
    }

    public function allComments()
    {
        return $this->hasMany(BlogComment::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    public function scopePublished($query)
    {
        return $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    public static function boot()
    {
        parent::boot();
        static::creating(function ($post) {
            if (empty($post->slug)) {
                $post->slug = Str::slug($post->title);
            }
        });
    }
}
