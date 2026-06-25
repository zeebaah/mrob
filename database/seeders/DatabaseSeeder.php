<?php

namespace Database\Seeders;

use App\Models\AboutPage;
use App\Models\CvJob;
use App\Models\CvProfile;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@mrob.dk')],
            [
                'name' => env('ADMIN_NAME', 'Mathias'),
                'password' => env('ADMIN_PASSWORD', 'password'),
            ],
        );

        AboutPage::current();

        $cv = CvProfile::current();

        CvJob::query()->upsert([
            [
                'id' => 1,
                'cv_profile_id' => $cv->id,
                'title' => 'Webudvikler',
                'company' => 'Eksempel ApS',
                'location' => 'København',
                'start_date' => '2022-01-01',
                'end_date' => null,
                'is_current' => true,
                'description' => '<p>Udvikling af webapplikationer med Laravel og moderne frontend.</p>',
                'sort_order' => 1,
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'cv_profile_id' => $cv->id,
                'title' => 'Junior udvikler',
                'company' => 'Tidligere Firma',
                'location' => 'Aarhus',
                'start_date' => '2019-06-01',
                'end_date' => '2021-12-01',
                'is_current' => false,
                'description' => '<p>Support og videreudvikling af interne systemer.</p>',
                'sort_order' => 2,
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ], ['id'], ['cv_profile_id', 'title', 'company', 'location', 'start_date', 'end_date', 'is_current', 'description', 'sort_order', 'is_published', 'updated_at']);

        Project::query()->upsert([
            [
                'id' => 1,
                'title' => 'Projekt 1',
                'slug' => 'projekt-1',
                'description' => 'Beskrivelse kommer snart.',
                'content' => '<p>Her kan du skrive mere om projektet i admin-panelet.</p>',
                'external_url' => null,
                'status' => 'Kommer snart',
                'sort_order' => 1,
                'is_published' => true,
                'opens_in_new_tab' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'title' => 'Projekt 2',
                'slug' => 'projekt-2',
                'description' => 'Beskrivelse kommer snart.',
                'content' => '<p>Her kan du skrive mere om projektet i admin-panelet.</p>',
                'external_url' => null,
                'status' => 'Kommer snart',
                'sort_order' => 2,
                'is_published' => true,
                'opens_in_new_tab' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'title' => 'Projekt 3',
                'slug' => 'projekt-3',
                'description' => 'Beskrivelse kommer snart.',
                'content' => '<p>Her kan du skrive mere om projektet i admin-panelet.</p>',
                'external_url' => null,
                'status' => 'Kommer snart',
                'sort_order' => 3,
                'is_published' => true,
                'opens_in_new_tab' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ], ['id'], ['title', 'slug', 'description', 'content', 'external_url', 'status', 'sort_order', 'is_published', 'opens_in_new_tab', 'updated_at']);
    }
}
