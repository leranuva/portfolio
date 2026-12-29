<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Services\PortfolioProjectPresentation;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function show(string $slug, PortfolioProjectPresentation $presentation): View
    {
        $project = Project::published()->where('slug', $slug)->with('category')->firstOrFail();

        return view('projects.show', ['project' => $project, 'detail' => $presentation->detail($project), 'demos' => $project->demos()->published()->with('project')->displayOrder()->get()]);
    }
}
