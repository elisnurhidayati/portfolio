<?php

namespace App\Http\Controllers;

use App\Models\Project;

class ProjectController extends Controller
{
    public function show(Project $project)
    {
        return view('projects.show', [
            'profile' => collect(config('portfolio'))
                ->except(['skills', 'experiences', 'certifications', 'projects'])
                ->all(),
            'project' => $project,
            'next'    => $project->next(),
        ]);
    }
}