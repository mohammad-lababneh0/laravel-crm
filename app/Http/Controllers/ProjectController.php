<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Client;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with('client')->latest()->get();
        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        $clients = Client::all();
        return view('projects.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'title'     => 'required|string|max:255',
        ]);

        Project::create([
            'client_id'   => $request->client_id,
            'title'       => $request->title,
            'description' => $request->description,
            'status'      => 'pending',
            'deadline'    => now(),
        ]);

        return redirect()->route('projects.index');
    }

    public function show(Project $project)
    {
        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $clients = Client::all();
        return view('projects.edit', compact('project', 'clients'));
    }

    public function update(Request $request, Project $project)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'title'     => 'required|string|max:255',
        ]);

        $project->update($request->all());

        return redirect()->route('projects.index');
    }

    public function destroy(Project $project)
    {
        $project->delete();
        return redirect()->route('projects.index');
    }

    public function deletedItems()
    {
        $projects = Project::onlyTrashed()->get();
    return view('projects.deleted_items', compact('projects'));
    }
    public function restore($id)
{
    $project = Project::withTrashed()->findOrFail($id);
    $project->restore();
    return redirect()->route('projects.index')->with('success');
}
}