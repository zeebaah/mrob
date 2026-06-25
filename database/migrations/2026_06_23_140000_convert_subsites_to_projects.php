<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('subsites')) {
            Schema::rename('subsites', 'projects');
        }

        Schema::table('projects', function (Blueprint $table) {
            if (! Schema::hasColumn('projects', 'slug')) {
                $table->string('slug')->nullable()->after('title');
            }

            if (! Schema::hasColumn('projects', 'content')) {
                $table->longText('content')->nullable()->after('description');
            }

            if (! Schema::hasColumn('projects', 'tile_image')) {
                $table->string('tile_image')->nullable()->after('content');
            }

            if (! Schema::hasColumn('projects', 'gallery')) {
                $table->json('gallery')->nullable()->after('tile_image');
            }
        });

        if (Schema::hasColumn('projects', 'url')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->renameColumn('url', 'external_url');
            });
        }

        Schema::table('projects', function (Blueprint $table) {
            $table->string('external_url')->nullable()->change();
        });

        $usedSlugs = DB::table('projects')
            ->whereNotNull('slug')
            ->pluck('slug')
            ->all();

        foreach (DB::table('projects')->orderBy('id')->get() as $row) {
            $updates = [];

            if (blank($row->slug)) {
                $base = Str::slug($row->title) ?: 'projekt-'.$row->id;
                $slug = $base;
                $suffix = 2;

                while (in_array($slug, $usedSlugs, true)) {
                    $slug = $base.'-'.$suffix;
                    $suffix++;
                }

                $usedSlugs[] = $slug;
                $updates['slug'] = $slug;
            }

            if ($row->external_url === '#') {
                $updates['external_url'] = null;
            }

            if ($updates !== []) {
                DB::table('projects')->where('id', $row->id)->update($updates);
            }
        }

        Schema::table('projects', function (Blueprint $table) {
            $table->string('slug')->nullable(false)->change();
        });

        $indexes = collect(DB::select('SHOW INDEX FROM projects'))
            ->pluck('Key_name')
            ->unique();

        if (! $indexes->contains('projects_slug_unique')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->unique('slug');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('projects')) {
            return;
        }

        Schema::table('projects', function (Blueprint $table) {
            if (collect(DB::select('SHOW INDEX FROM projects'))->pluck('Key_name')->contains('projects_slug_unique')) {
                $table->dropUnique(['slug']);
            }

            if (Schema::hasColumn('projects', 'slug')) {
                $table->dropColumn(['slug', 'content', 'tile_image', 'gallery']);
            }

            if (Schema::hasColumn('projects', 'external_url')) {
                $table->renameColumn('external_url', 'url');
            }
        });

        Schema::rename('projects', 'subsites');
    }
};
