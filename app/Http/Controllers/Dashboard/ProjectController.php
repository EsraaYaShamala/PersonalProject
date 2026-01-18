<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = Project::latest()->paginate(10);

        return view('dashboard.projects.index', compact(['projects']));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $project = new Project();
        return view('dashboard.projects.create', compact(['project']));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "title" => "required",
            "image" => "required|image|mimes:jpg,jpeg,png,webp|max:2048",
            'link' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $path = "";
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $path = Project::UploadImage($file);
        }

        try {
            Project::create([
                "title" => $request->title,
                "image" => $path,
                'link' => $request->link,
                'description' => $request->description,
            ]);
        } catch (\Exception $e) {
            flash()->error("Project can't created successfully!");
            return back();
        }
        flash()->success("Project created successfully!");
        return redirect(route('projects.index'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        return view('dashboard.projects.edit', compact(['project']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        $data = $request->validate([
            "title" => "required",
            'link' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $path = "";
        if ($request->hasFile('image')) {
            File::delete(public_path($project->image));
            $file = $request->file('image');
            $path = Project::UploadImage($file);
            $data['image'] = $path;
        }

        try {
            $project->update($data);
        } catch (\Exception $e) {
            flash()->error("Project can't updated successfully!");
            return back();
        }
        flash()->success("Project updated successfully!");
        return redirect(route('projects.index'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        File::delete(public_path($project->image));
        $project->delete();
        flash()->warning("Project deleted successfully!");
        return redirect(route('projects.index'));
    }
}
