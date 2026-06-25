<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    protected $model = Project::class;

    public function definition(): array
    {
        $title = fake()->words(2, true);

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(100, 999),
            'description' => fake()->sentence(),
            'content' => '<p>'.fake()->paragraph().'</p>',
            'external_url' => null,
            'status' => 'Aktiv',
            'sort_order' => fake()->numberBetween(1, 10),
            'is_published' => true,
            'opens_in_new_tab' => true,
        ];
    }
}
