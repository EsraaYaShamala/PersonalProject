<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $messages = Message::latest()->paginate(10);

        return view('dashboard.messages.index', compact(['messages']));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $message = new Message();
        return view('dashboard.messages.create', compact(['message']));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "name" => "required",
            "email" => "required",
            "phone" => "required|max:16",
            "message" => "required",
        ]);

        try {
            Message::create($request->all());
        } catch (\Exception $e) {
            flash()->error("Message can't created successfully!");
            return back();
        }
        flash()->success("Message created successfully!");
        return redirect(route('messages.index'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Message $message)
    {
        return view('dashboard.messages.edit', compact(['message']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Message $message)
    {
        $request->validate([
            "name" => "required",
            "email" => "required",
            "phone" => "required|max:16",
            "message" => "required",
        ]);

        try {
            $message->update($request->all());
        } catch (\Exception $e) {
            flash()->error("Message can't updated successfully!");
            return back();
        }
        flash()->success("Message updated successfully!");
        return redirect(route('messages.index'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Message $message)
    {
        $message->delete();
        flash()->warning("Message deleted successfully!");
        return redirect(route('messages.index'));
    }
}
