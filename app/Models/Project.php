<?php

namespace App\Models;

use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'title',
    'slug',
    'description',
    'content',
    'tile_image',
    'gallery',
    'external_url',
    'status',
    'sort_order',
    'is_published',
    'opens_in_new_tab',
])]
class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'gallery' => 'array',
            'is_published' => 'boolean',
            'opens_in_new_tab' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->orderBy('title');
    }

    public function tileImageUrl(): string
    {
        if ($this->tile_image && Storage::disk('public')->exists($this->tile_image)) {
            return Storage::disk('public')->url($this->tile_image);
        }

        return asset('images/logo-icon.png');
    }

    /**
     * @return list<string>
     */
    public function galleryUrls(): array
    {
        return collect($this->gallery ?? [])
            ->filter(fn (mixed $path): bool => is_string($path) && $path !== '')
            ->filter(fn (string $path): bool => Storage::disk('public')->exists($path))
            ->map(fn (string $path): string => Storage::disk('public')->url($path))
            ->values()
            ->all();
    }
}
