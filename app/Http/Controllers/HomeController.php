<?php

namespace App\Http\Controllers;

use App\Models\Certification;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;

class HomeController extends Controller
{
    public function __invoke()
    {
        return view('pages.home', [
            'profile'        => collect(config('portfolio'))
                ->except(['skills', 'experiences', 'certifications', 'projects'])
                ->all(),
            'experiences'    => Experience::all(),
            'certifications' => Certification::all(),
            'skills'         => Skill::all(),
            'projects'       => Project::all(),
        ]);
    }
}