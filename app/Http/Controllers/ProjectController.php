<?php

namespace App\Http\Controllers;

use App\Models\Client; 
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
      $projects = \App\Models\Project::with('client')->get();
    return view('projects.index', compact('projects'));
    }

    public function create()
    {
       $clients = \App\Models\Client::all();
    return view('projects.create', compact('clients'));
    }

    public function store(Request $request)
{
    $request->validate([
        'client_id'   => 'required',
        'title'       => 'required',
        'description' => 'nullable',
    ]);

    \App\Models\Project::create($request->all());

    return redirect()->route('projects.index');
}
    public function edit($id)
    {
        $clients = \App\Models\Client::all();
    return view('projects.edit', compact('project', 'clients'));
    }

    public function update(Request $request, \App\Models\Project $project)
{
    $project->update($request->all());
    return redirect()->route('projects.index');
}

public function show(\App\Models\Project $project)
{
    $project->load('client');
    return view('projects.show', compact('project'));
}
}