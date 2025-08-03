<?php

namespace App\Http\Controllers;

use Auth;
use Illuminate\Http\Request;

class Admin extends Controller
{
    //
    public function loginForm()
    {


        return view('admins.auth.login');
    }

    public function login(Request $request)
    {

        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        // Attempt login using default guard
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password], $request->remember)) {
            $request->session()->regenerate();

            // Redirect to admin dashboard or preferred page
            return redirect()->intended(route('admin.list'));
        }

        // If login fails, redirect back with an error
        return back()->with('error', 'អាសយដ្ឋានអ៊ីមែលឬពាក្យសម្ងាត់មិនត្រឹមត្រូវ។')->withInput();


    }

    public function logout()
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();

        return redirect()->route('admin.loginForm')->with('success', 'បានចេញពីប្រព័ន្ធដោយជោគជ័យ!');
    }
}
