<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        $projects = Project::all();
        return view('project.index', compact('projects'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'college_id' => ['required', 'exists:colleges,id'],
            'project_type' => ['required', 'string', 'max:255'],
            'project_title' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ]);

        Project::create($validated);

        return redirect()->route('project.index')->with('status', 'Project added successfully!');
    }

    public function edit(Project $project): View
    {
        $colleges = \App\Models\College::all();
        return view('project.edit', compact('project', 'colleges'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $validated = $request->validate([
            'college_id' => ['required', 'exists:colleges,id'],
            'project_type' => ['required', 'string', 'max:255'],
            'project_title' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ]);

        $project->update($validated);

        return redirect()->route('project.index')->with('status', 'Project updated successfully!');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();
        return redirect()->route('project.index')->with('status', 'Project deleted successfully!');
    }
}
