<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Education;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $educations = Education::latest()->paginate(10);

        return view('dashboard.educations.index', compact(['educations']));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $education = new Education();
        return view('dashboard.educations.create', compact(['education']));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "collage" => "required",
            "location" => "required",
            "degree" => "required",
            "start_date" => "required",
            "end_date" => "required",
        ]);

        try {
            Education::create($request->all());
        } catch (\Exception $e) {
            flash()->error("Education can't created successfully!");
            return back();
        }
        flash()->success("Education created successfully!");
        return redirect(route('educations.index'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Education $education)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Education $education)
    {
        return view('dashboard.educations.edit', compact(['education']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Education $education)
    {
        $request->validate([
            "collage" => "required",
            "location" => "required",
            "degree" => "required",
            "start_date" => "required",
            "end_date" => "required",
        ]);

        try {
            $education->update($request->all());
        } catch (\Exception $e) {
            flash()->error("Education can't updated successfully!");
            return back();
        }
        flash()->success("Education updated successfully!");
        return redirect(route('educations.index'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Education $education)
    {
        $education->delete();
        flash()->warning("Education deleted successfully!");
        return redirect(route('educations.index'));
    }
}
