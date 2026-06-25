<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'heading',
    'content',
    'image',
])]
class AboutPage extends Model
{
    public static function current(): self
    {
        return static::query()->firstOrCreate([], [
            'heading' => 'Hej, jeg er Mathias',
            'content' => '<p>Velkommen til min personlige side. Her samler jeg mine projekter, eksperimenter og undersider under ét metallisk tag.</p><p>Jeg arbejder med webudvikling og bygger løbende nye ting — denne side er hubben, hvorfra du kan finde rundt til det hele.</p>',
            'image' => null,
        ]);
    }

    public function imageUrl(): string
    {
        if ($this->image && Storage::disk('public')->exists($this->image)) {
            return Storage::disk('public')->url($this->image);
        }

        return asset('images/logo.png');
    }
}
