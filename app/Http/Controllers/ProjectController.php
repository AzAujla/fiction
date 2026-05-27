<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Inertia\Inertia;

class ProjectController extends Controller
{
    static array $validation_rules = [
        'name' => ['required', 'string', 'max:255'],
    ];

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = Auth::user()->projects()->latest()->with('user')->paginate(15);
        return Inertia::render('Projects/Index', compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $project = new Project();
        $readonly = false;
        return Inertia::render('Projects/Form', compact('project', 'readonly'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate(self::$validation_rules);
        $project = Auth::user()->projects()->create($validated);
        return redirect()->route('projects.show', $project)->with('flash', [
            'type' => 'success',
            'message' => 'Created ' . $project->name
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        $readonly = true;
        $project->load('user');
        return Inertia::render('Projects/Form', compact('project', 'readonly'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        $readonly = false;
        $project->load('user');
        return Inertia::render('Projects/Form', compact('project', 'readonly'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        $validated = $request->validate(self::$validation_rules);
        $project->update($validated);
        return redirect()->route('projects.show', $project)->with('flash', [
            'type' => 'success',
            'message' => 'Updated ' . $project->name
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        if (Session::get('current_project')->id == $project->id) {
            Session::put('current_project', null);
        }
        if (Auth::id() == $project->user_id) {
            $project->delete();
            return redirect()->route('projects.index')->with('flash', [
                'type' => 'success',
                'message' => 'Deleted ' . $project->name
            ]);
        }
        return back()->with('flash', [
            'type' => 'error',
            'message' => 'You do not have permission to delete this project'
        ]);
    }

    public function switch(Project $project)
    {

        $current = Session::get('current_project');

        if ($current && $current["id"] === $project->id) {
            Session::forget('current_project');
        } else {
            Session::put('current_project', $project);
        }


        return back()->with('flash', [
            'type' => 'success',
            'message' => 'Switched to ' . $project->name,
        ]);
    }
}
