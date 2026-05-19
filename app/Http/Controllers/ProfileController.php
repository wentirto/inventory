<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    public function profile(Request $request, $id)
    {
        $loggedInUserId = Auth::id();

        if ($loggedInUserId != $id) {

            abort(403, 'Unauthorized access to this profile.');
        }

        $data = User::findOrFail($id);

        return view('profile.index', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        // Validasi data
        $validated = Validator::make($request->all(), [
            'firstname' => 'nullable|string|max:50',
            'lastname' => 'nullable|string|max:20',
            'email' => 'nullable|string|email|max:255|unique:users,email,' . $id,
            'password' => 'nullable|string|max:255',
            'phonenumber' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'state' => 'nullable|string|max:150',
            'zipcode' => 'nullable|string|max:15',
            'country' => 'nullable|string|max:150',
            'organization' => 'nullable|string|max:150',
            'avatar' => 'nullable|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validated->fails()) return redirect()->back()->withInput()->withErrors($validated);

        $data['firstname'] = $request->firstname;
        $data['lastname'] = $request->lastname;
        $data['email'] = $request->email;
        $data['phonenumber'] = $request->phonenumber;
        $data['address'] = $request->address;
        $data['state'] = $request->state;
        $data['zipcode'] = $request->zipcode;
        $data['country'] = $request->country;
        $data['organization'] = $request->organization;

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('avatar')) {
            $avatar = $request->file('avatar');
            $filename = date('Y-m-d') . '-' . $avatar->getClientOriginalName();
            $path = 'profile-ava/' . $filename;

            // Simpan file ke storage
            Storage::disk('public')->put($path, file_get_contents($avatar));

            // Update field avatar hanya jika ada file yang diunggah
            $data['avatar'] = $filename;
        }
        // dd($request->all());
        User::whereId($id)->update($data);

        return redirect()->route('profile', ['id' => $user->id])->with('success', 'Profile updated successfully.');
    }
}
