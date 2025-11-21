<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $myProjects = Project::where('leader_id', $user->id)->get();

        $memberProjects = $user->projectsAsMember()->get();

        return view('projects.index', compact('myProjects', 'memberProjects'));
    }

    public function create()
    {
        $users = User::all();
        return view('projects.create', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
            'completed_tasks' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'members' => 'nullable|array',
        ]);

        $project = Project::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'completed_tasks' => $validated['completed_tasks'] ?? '',
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'leader_id' => Auth::id(),
        ]);

        if (!empty($validated['members'])) {
            $project->members()->attach($validated['members']);
        }

        return redirect()->route('projects.index')->with('success', 'Projekt kreiran!');
    }

    public function show(Project $project)
    {
        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $users = User::all();

        return view('projects.edit', compact('project', 'users'));
    }

    public function update(Request $request, Project $project)
    {
        $user = Auth::user();

        if ($user->id === $project->leader_id) {
            $project->update($request->only([
                'name', 'description', 'price', 'completed_tasks',
                'start_date', 'end_date'
            ]));

            $project->members()->sync($request->members ?? []);
        }
        else {
            $request->validate([
                'completed_tasks' => 'required|string'
            ]);

            $project->update([
                'completed_tasks' => $request->completed_tasks
            ]);
        }

        return redirect()->route('projects.show', $project);
    }

    public function destroy(Project $project)
    {
        $project->delete();
        return redirect()->route('projects.index');
    }
}
