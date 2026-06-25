<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'heading',
    'summary',
    'skills',
])]
class CvProfile extends Model
{
    protected function casts(): array
    {
        return [
            'skills' => 'array',
        ];
    }

    public static function current(): self
    {
        return static::query()->firstOrCreate([], [
            'heading' => 'CV',
            'summary' => '<p>Kort introduktion om mig og min erfaring.</p>',
            'skills' => ['Laravel', 'PHP', 'JavaScript', 'Tailwind CSS'],
        ]);
    }

    /**
     * @return HasMany<CvJob, $this>
     */
    public function jobs(): HasMany
    {
        return $this->hasMany(CvJob::class);
    }

    /**
     * @return HasMany<CvJob, $this>
     */
    public function publishedJobs(): HasMany
    {
        return $this->jobs()
            ->where('is_published', true)
            ->orderByDesc('start_date')
            ->orderBy('sort_order')
            ->orderBy('title');
    }
}
