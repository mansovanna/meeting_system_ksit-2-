<?php

namespace App\Http\Controllers;

use App\Models\LocalMeeting;
use App\Models\Meeting;
use App\Models\Member;
use App\Models\PinLocalMeeting;
use App\Models\PinMermber;
use Illuminate\Http\Request;

class MeetingController extends Controller
{
    //
    public function index(Request $request)
    {
        //

        $meetings = Meeting::with('members')->latest()->paginate($request->input('per_page', 10));
        return view('admins.home.views.index', compact('meetings'));

        // return response()->json($meetings);
    }

    public function create()
    {
        // show form
        $locals = LocalMeeting::latest()->get();
        $members = Member::latest()->get();

        return view('admins.home.views.create_meeting', compact('locals', 'members'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'body' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i',
            'location' => 'required',
            // 'location' => 'required|array',
            // 'location.*' => 'exists:local_meetings,id',
            'members' => 'required|array',
            'members.*' => 'exists:members,id',
        ]);

        $meeting = Meeting::create([
            'title' => $request->input('title'),
            'body' => $request->input('body'),
            'start_date' => $request->input('start_date'),
            'end_date' => $request->input('end_date'),
            'start_time' => $request->input('start_time'),
            'end_time' => $request->input('end_time'),
            'local_id' => $request->input('location')
        ]);



        // Save meeting members
        foreach ($request->input('members') as $userId) {
            PinMermber::create([
                'meeting_id' => $meeting->id,
                'member_id' => $userId,
            ]);
        }

        return redirect()->route('admin.list')->with('success', 'ការបញ្ចូលទិន្នន័យបានជោគជ័យ!');
    }

    public function show(Request $request)
    {
        // details id
        // return view('admins.home.views.update_meeting');
        dd($request);
    }


    public function edit($id)
    {
        $meeting = Meeting::with('members')->findOrFail($id);
        $locals = LocalMeeting::latest()->get();
        $members = Member::latest()->get();

        return view('admins.home.views.update_meeting', compact('meeting', 'locals', 'members'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string',
            'body' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i',
            'location' => 'required|exists:local_meetings,id',
            'members' => 'required|array',
            'members.*' => 'exists:members,id',
        ]);

        $meeting = Meeting::findOrFail($id);

        $meeting->update([
            'title' => $request->input('title'),
            'body' => $request->input('body'),
            'start_date' => $request->input('start_date'),
            'end_date' => $request->input('end_date'),
            'start_time' => $request->input('start_time'),
            'end_time' => $request->input('end_time'),
            'local_id' => $request->input('location'),
        ]);

        // Sync member relations (clear old, add new)
        $meeting->members()->sync($request->input('members'));

        return redirect()->route('admin.list')->with('success', 'បានធ្វើបច្ចុប្បន្នភាពប្រជុំព័ត៌មានដោយជោគជ័យ!');
    }

    public function status(Request $request, $id)
    {
        $request->validate([
            'status' => 'required',
        ]);

        $meeting = Meeting::findOrFail($id);

        $data = $meeting->update([
            'status' => $request->input('status')
        ]);

        if(!$data){
            return response()->json([
                'error' => 'Null'
            ]);
        }

        return redirect()->route('admin.list')->with('success', 'Update Statsu Success!');

    }

    public function destroy($id)
    {
        //
        $local = Meeting::findOrFail($id);
        $local->delete();

        return redirect()->route('admin.local_meetings.list')->with('success', 'Deleted Successfuly!!');
    }
}
