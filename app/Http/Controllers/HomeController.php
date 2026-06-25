<?php

namespace App\Http\Controllers;

use App\Models\AboutPage;
use App\Models\Project;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('welcome', [
            'projects' => Project::query()->published()->get(),
            'about' => AboutPage::current(),
        ]);
    }
}
