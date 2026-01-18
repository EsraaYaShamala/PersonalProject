<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Language;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $languages = Language::latest()->paginate(10);

        return view('dashboard.languages.index', compact(['languages']));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $language = new Language();
        return view('dashboard.languages.create', compact(['language']));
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
            Language::create($request->all());
        } catch (\Exception $e) {
            flash()->error("Language can't created successfully!");
            return back();
        }
        flash()->success("Language created successfully!");
        return redirect(route('languages.index'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Language $language)
    {
        return view('dashboard.languages.edit', compact(['language']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Language $language)
    {
        $request->validate([
            "title" => "required"
        ]);

        try {
            $language->update($request->all());
        } catch (\Exception $e) {
            flash()->error("Language can't updated successfully!");
            return back();
        }
        flash()->success("Language updated successfully!");
        return redirect(route('languages.index'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Language $language)
    {
        $language->delete();
        flash()->warning("Language deleted successfully!");
        return redirect(route('languages.index'));
    }
}
