<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class AdminProfileController extends Controller
{

    /**
     * Display the user's profile form.
     */
    public function edit(Request $request)
    {
        return view('admin.profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        //echo "<pre>"; print_r($request->all()); exit;
        // Validate and update profile image if uploaded
        if ($request->hasFile('profile_picture')) {
            $filename = time() . '.' . $request->profile_picture->getClientOriginalExtension();
            $request->profile_picture->move(public_path('uploads/users'), $filename);
            $user->profile_picture = 'uploads/users/' . $filename;
           // echo "<pre>"; print_r($user); exit;
        }
        $user->save();
        // Check if password fields are provided and validate them
        if (!empty($request->old_password) || !empty($request->password)) {
            $request->validate([
                'old_password' => ['required', 'current_password'],
                'password' => ['required', 'confirmed', 'min:6'], // Adjust the validation rules as needed
            ]);

            // Update the password
            $user->password = bcrypt($request->password);
        }

        $user->save();

        return Redirect::route('admin.profile.edit')->with('success', 'Profile updated successfully');
    }

    /**
     * Delete the user's account.
     */
   
}
