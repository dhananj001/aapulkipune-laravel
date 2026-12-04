<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Trustee extends Model
{
    use HasTranslations;

    protected $fillable = [
        'name',
        'role',
        'note',
        'initials',
        'photo_path',
        'type',
        'sort_order',
        'is_active',
    ];

    public function getPhotoUrlAttribute(): ?string
    {
        if (empty($this->photo_path)) {
            return null;
        }

        return str_starts_with($this->photo_path, 'assets/')
            ? asset($this->photo_path)
            : asset('storage/' . $this->photo_path);
    }

    protected function casts(): array
    {
        return [
            'name' => 'array',
            'role' => 'array',
            'note' => 'array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }
}
