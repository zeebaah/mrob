<?php

namespace App\Http\Controllers;

use App\Models\CvProfile;
use Illuminate\View\View;

class CvController extends Controller
{
    public function __invoke(): View
    {
        $cv = CvProfile::current();
        $cv->load('publishedJobs');

        return view('cv.show', [
            'cv' => $cv,
            'jobs' => $cv->publishedJobs,
        ]);
    }
}
