<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $skills = Skill::latest()->paginate(10);

        return view('dashboard.skills.index', compact(['skills']));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $skill = new Skill();
        return view('dashboard.skills.create', compact(['skill']));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "title" => "required"
        ]);
        try {
            Skill::create($request->all());
        } catch (\Exception $e) {
            flash()->error("Skill can't created successfully!");
            return back();
        }
        flash()->success("Skill created successfully!");
        return redirect(route('skills.index'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Skill $skill)
    {
        return view('dashboard.skills.edit', compact(['skill']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Skill $skill)
    {
        $request->validate([
            "title" => "required"
        ]);

        try {
            $skill->update($request->all());
        } catch (\Exception $e) {
            flash()->error("Skill can't updated successfully!");
            return back();
        }
        flash()->success("Skill updated successfully!");
        return redirect(route('skills.index'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Skill $skill)
    {
        $skill->delete();
        flash()->warning("Skill deleted successfully!");
        return redirect(route('skills.index'));
    }
}
