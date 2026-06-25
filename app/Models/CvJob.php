<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'cv_profile_id',
    'title',
    'company',
    'location',
    'start_date',
    'end_date',
    'is_current',
    'description',
    'sort_order',
    'is_published',
])]
class CvJob extends Model
{
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_current' => 'boolean',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<CvProfile, $this>
     */
    public function profile(): BelongsTo
    {
        return $this->belongsTo(CvProfile::class, 'cv_profile_id');
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('is_published', true)
            ->orderByDesc('start_date')
            ->orderBy('sort_order')
            ->orderBy('title');
    }

    public function periodLabel(): string
    {
        $start = $this->start_date?->translatedFormat('M Y') ?? '';

        if ($this->is_current || blank($this->end_date)) {
            return trim($start.' — nu');
        }

        return trim($start.' — '.$this->end_date->translatedFormat('M Y'));
    }

    protected static function booted(): void
    {
        static::saving(function (CvJob $job): void {
            if ($job->is_current) {
                $job->end_date = null;
            }
        });
    }
}
