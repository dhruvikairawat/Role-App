<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit');
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required',
        ]);

        auth()->user()->update([
            'name' => $request->name,
        ]);

        return back()->with('success', 'Profile updated');
    }
}
