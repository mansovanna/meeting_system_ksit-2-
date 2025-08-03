<?php

namespace App\Http\Controllers;

use App\Models\LocalMeeting;
use Illuminate\Http\Request;

class LocalMeetingController extends Controller
{
    //
    public function index(Request $request)
    {

        // ::paginate($request->input('per_page', 10));
        $locals = LocalMeeting::latest()->paginate($request->input('per_page', 10));

        return view('admins.local_meeting.views.index', compact('locals'));
    }

    public function create()
    {
        return view('admins.local_meeting.views.create_local_meeting');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
        ]);

        try {
            $local = LocalMeeting::create([
                'title' => $request->input('title'),
            ]);

            return redirect()->back()->with('success', 'បានបង្កើតទីតាំងដោយជោគជ័យ!');
        } catch (\Exception $e) {
            return redirect()->route('admin.local_meetings.list')->with('error', 'បរាជ័យក្នុងការបង្កើតទិន្នន័យ!');
        }


    }


    public function edit($id)
    {
        $local = LocalMeeting::findOrFail($id);

        return view('admins.local_meeting.views.update_local_meeting', compact('local'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string',
        ]);

        $local = LocalMeeting::findOrFail($id);

        $local->title = $request->input('title');
        $local->save();

        return redirect()->route('admin.local_meetings.list')->with('success', 'បានកែប្រែទិន្នន័យដោយជោគជ័យ!');
    }

    public function destroy($id)
    {
        $local = LocalMeeting::findOrFail($id);
        $local->delete();

        return redirect()->back()->with('success', 'បានលុបទិន្នន័យដោយជោគជ័យ!');
    }

}
