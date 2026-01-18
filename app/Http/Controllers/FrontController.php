<?php

namespace App\Http\Controllers;

use App\Mail\ContactUs;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Language;
use App\Models\Message;
use App\Models\Project;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class FrontController extends Controller
{
    public function index()
    {
        $user = User::findOrFail(1);
        return view('front.index', compact(['user']));
    }

    public function resume()
    {
        $experiences = Experience::latest()->get();
        $educations = Education::latest()->get();
        $skills = Skill::latest()->get();
        $languages = Language::latest()->get();
        return view('front.resume', compact(['experiences', 'educations', 'skills', 'languages']));
    }

    public function projects()
    {
        $projects = Project::all();
        return view('front.projects', compact(['projects']));
    }

    public function contact()
    {
        return view('front.contact');
    }

    public function contact_mail(Request $request)
    {
        $request->validate([
            'name' => 'required|min:2|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required',
        ]);

        //save massage in database
        Message::create($request->all());

        //mail admin
        Mail::to('admin@gmail.com')->send(new ContactUs($request->except('_token')));
        flash()->success("Mail was sent successfully!");
        return redirect()->back();
    }
}
