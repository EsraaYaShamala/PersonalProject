<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Setting;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    function index()
    {
        return view('dashboard');
    }

    function messages()
    {
        $messages = Message::latest()->paginate(10);

        return view('dashboard.messages.index', compact(['messages']));
    }

    function show_messages(Message $message)
    {
        return view('dashboard.messages.show', compact(['message']));
    }

    function settings()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('dashboard.settings', compact(['settings']));
    }

    function save_settings(Request $request)
    {
        $settings = $request->except('_token', '_method');

        try {
            foreach ($settings as $key => $value) {
                Setting::updateOrCreate([
                    'key' => $key
                ], [
                    'value' => $value
                ]);
            }
        } catch (\Exception $e) {
            flash()->error("Setting can't updated successfully!");
            return back();
        }
        flash()->success("Setting updated successfully!");
        return redirect()->back();
    }
}
