<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $members = Member::latest()->paginate($request->input('per_page', 10));

        return view('admins.members.views.index', compact('members'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //

        return view('admins.members.views.create_member');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'title' => 'required|string'
        ]);


        Member::create([
            'title' => $request->input('title')
        ]);

        return redirect()->route('admin.member.list')->with('success', 'Created Successfuly!!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Member $member)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $member = Member::findOrFail($id);
        return view('admins.members.views.update_member', compact('member'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Member $member)
    {
        //
        // 1. Validate request data
        $request->validate([
            'title' => 'required|string',
            // Add more fields as needed
        ]);

        // 2. Update member
        $member->update([
            'title' => $request->input('title'),
            // Add other fields here
        ]);

        // 3. Redirect
        return redirect()->route('admin.member.list')->with('success', 'Member updated successfully.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( $id)
    {
        $member= Member::findOrFail($id);
        $member->delete();
        return redirect()->route('admin.member.list')->with('success', 'Member deleted successfully.');
    }

}
