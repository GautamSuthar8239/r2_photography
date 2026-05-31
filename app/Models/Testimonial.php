<?php

namespace App\Models;

use App\Models\Concerns\HasActivityLogs;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasActivityLogs;
    protected $fillable = [
        'client_name',
        'role',
        'rating',
        'text',
        'avatar',
        'is_published',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function getInitialAttribute(): string
    {
        return strtoupper(substr($this->client_name, 0, 1));
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('created_at', 'desc');
    }
}
