<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Experience;
use Illuminate\Http\Request;

class ExperienceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $experiences = Experience::latest()->paginate(10);

        return view('dashboard.experiences.index', compact(['experiences']));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $experience = new Experience();
        return view('dashboard.experiences.create', compact(['experience']));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "title" => "required",
            "company" => "required",
            "location" => "required",
            "start_date" => "required",
            "end_date" => "required",
        ]);

        try {
            Experience::create($request->all());
        } catch (\Exception $e) {
            flash()->error("Experience can't created successfully!");
            return back();
        }
        flash()->success("Experience created successfully!");
        return redirect(route('experiences.index'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Experience $experience)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Experience $experience)
    {
        return view('dashboard.experiences.edit', compact(['experience']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Experience $experience)
    {
        $request->validate([
            "title" => "required",
            "company" => "required",
            "location" => "required",
            "start_date" => "required",
            "end_date" => "required",
        ]);

        try {
            $experience->update($request->all());
        } catch (\Exception $e) {
            flash()->error("Experience can't updated successfully!");
            return back();
        }
        flash()->success("Experience updated successfully!");
        return redirect(route('experiences.index'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Experience $experience)
    {
        $experience->delete();
        flash()->warning("Experience deleted successfully!");
        return redirect(route('experiences.index'));
    }
}
