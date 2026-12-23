<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SocialLink extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'platform',
        'label',
        'url',
        'icon',
        'color',
        'show_in_widget',
        'order',
        'status',
    ];

    protected $casts = [
        'show_in_widget' => 'boolean',
        'status'         => 'boolean',
    ];

    /** Always include these in JSON */
    protected $appends = ['href', 'color_or_default', 'icon_or_default'];

    public function getHrefAttribute(): string
    {
        $platform = strtolower($this->platform);
        $url = trim((string) $this->url);

        if ($platform === 'whatsapp') {
            $digits = preg_replace('/\D+/', '', $url);
            if ($digits) return "https://wa.me/{$digits}";
            return 'https://wa.me/';
        }

        return $url ?: '#';
    }

    public function getColorOrDefaultAttribute(): string
    {
        if ($this->color) return $this->color;

        return match (strtolower($this->platform)) {
            'facebook'   => '#1877f2',
            'youtube'    => '#ff0000',
            'whatsapp'   => '#25d366',
            'twitter', 'x' => '#000000',
            'instagram'  => '#e1306c',
            'linkedin'   => '#0a66c2',
            'tiktok'     => '#000000',
            default      => '#4b5563',
        };
    }

    public function getIconOrDefaultAttribute(): string
    {
        if ($this->icon) return $this->icon;

        return match (strtolower($this->platform)) {
            'facebook'   => 'fab fa-facebook-f',
            'youtube'    => 'fab fa-youtube',
            'whatsapp'   => 'fab fa-whatsapp',
            'twitter', 'x' => 'fab fa-x-twitter',
            'instagram'  => 'fab fa-instagram',
            'linkedin'   => 'fab fa-linkedin-in',
            'tiktok'     => 'fab fa-tiktok',
            default      => 'fas fa-link',
        };
    }

    public function scopeActive($q)
    {
        return $q->where('status', true);
    }
    public function scopeOrdered($q)
    {
        return $q->orderBy('order');
    }
    public function scopeInWidget($q)
    {
        return $q->where('show_in_widget', true);
    }

    public static function getPlatforms(): array
    {
        return [
            'facebook'  => 'Facebook',
            'youtube'   => 'YouTube',
            'whatsapp'  => 'WhatsApp',
            'twitter'   => 'Twitter / X',
            'instagram' => 'Instagram',
            'linkedin'  => 'LinkedIn',
            'tiktok'    => 'TikTok',
        ];
    }
}
