<?php

namespace App\Http\Controllers;

use App\Models\Client; 
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with('client')->get();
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
            'title' => 'required',
            'description' => 'required',
            'deadline' => 'required|date',
            'client_id' => 'required',
            'status' => 'required',
        ]);

        Project::create($request->all());

        return redirect()->route('projects.index')->with('success', 'Project created successfully!');
    }

    public function destroy($id)
    {
        $project = Project::findOrFail($id);
        $project->delete();

        return redirect()->route('projects.index')->with('success', 'تم حذف المشروع بنجاح!');
    }

    public function edit($id)
    {
        $project = Project::findOrFail($id);
        $clients = Client::all();
        return view('projects.edit', compact('project', 'clients'));
    }
}