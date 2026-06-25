<?php

use App\Http\Controllers\CvController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/cv', CvController::class)->name('cv.show');
Route::get('/projekter/{project:slug}', [ProjectController::class, 'show'])->name('projects.show');

Route::get('/site.webmanifest', function () {
    return response()->json([
        'name' => config('app.name'),
        'short_name' => config('app.name'),
        'description' => config('app.name'),
        'start_url' => url('/'),
        'scope' => url('/'),
        'display' => 'standalone',
        'orientation' => 'portrait-primary',
        'background_color' => '#fafafa',
        'theme_color' => '#fafafa',
        'icons' => [
            [
                'src' => asset('icon-192.png'),
                'sizes' => '192x192',
                'type' => 'image/png',
                'purpose' => 'any',
            ],
            [
                'src' => asset('icon-512.png'),
                'sizes' => '512x512',
                'type' => 'image/png',
                'purpose' => 'any',
            ],
            [
                'src' => asset('icon-512.png'),
                'sizes' => '512x512',
                'type' => 'image/png',
                'purpose' => 'maskable',
            ],
        ],
    ], 200, ['Content-Type' => 'application/manifest+json']);
})->name('manifest');
