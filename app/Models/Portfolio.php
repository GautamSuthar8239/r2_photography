<?php

namespace App\Models;

use App\Models\Concerns\HasActivityLogs;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Portfolio extends Model
{
    use HasActivityLogs;
    protected $fillable = [
        'title',
        'slug',
        'category',
        'description',
        'image_path',
        'sort_order',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public static array $categories = [
        'wedding' => 'Wedding',
        'prewedding' => 'Pre-Wedding',
        'portrait' => 'Portrait',
        'event' => 'Event',
        'bridal' => 'Bridal',
        'fashion' => 'Fashion',
        'commercial' => 'Commercial',
    ];

    public function getCategoryLabelAttribute(): string
    {
        return self::$categories[$this->category] ?? ucfirst($this->category);
    }

    protected static function booted(): void
    {
        static::creating(function (self $portfolio) {
            if (empty($portfolio->slug)) {
                $portfolio->slug = Str::slug($portfolio->title);
            }
        });
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('created_at', 'desc');
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    public function getImageUrlAttribute(): string
    {
        $path = $this->image_path;

        if (str_starts_with($path, '/images/')) {
            return asset($path);
        }

        if (\Storage::disk('public')->exists($path)) {
            return \Storage::disk('public')->url($path);
        }

        $fallback = \Storage::disk('public')->files('portfolio');
        if (! empty($fallback)) {
            return \Storage::disk('public')->url($fallback[0]);
        }

        return asset('logo/og-image.png');
    }
}
