<?php

namespace App\Models;

use App\Models\Concerns\HasActivityLogs;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasActivityLogs;
    protected $fillable = [
        'reviewer_name',
        'email',
        'rating',
        'service',
        'text',
        'location',
        'is_approved',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'is_approved' => 'boolean',
        ];
    }

    public function getInitialAttribute(): string
    {
        return strtoupper(substr($this->reviewer_name, 0, 1));
    }

    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    public function scopeLatest($query)
    {
        return $query->orderBy('created_at', 'desc');
    }
}
