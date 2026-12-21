<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Upload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('admin.profile', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $request->validate([
            'name' => 'required|string|max:191',
            'username' => ['required', 'string', 'max:60', 'regex:/^[A-Za-z0-9_.-]+$/', Rule::unique('users')->ignore($user->id)],
            'email' => ['required', 'email', 'max:191', Rule::unique('users')->ignore($user->id)],
            'avatar_file' => 'nullable|'.Upload::IMAGE_RULE,
            'current_password' => 'nullable|required_with:password|current_password',
            'password' => ['nullable', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [], [
            'name' => __('admin.f.name'), 'username' => __('admin.f.username'), 'email' => __('admin.f.email'),
            'current_password' => __('admin.f.current_password'), 'password' => __('admin.f.new_password'),
        ]);

        $user->fill($request->only('name', 'username', 'email'));
        if ($request->hasFile('avatar_file')) {
            $user->avatar = Upload::store($request->file('avatar_file'));
        } elseif ($request->boolean('avatar_remove')) {
            $user->avatar = null;
        }
        if ($request->filled('password')) {
            $user->password = $request->input('password');
        }
        $user->save();

        return back()->with('success', __('admin.profile_saved'));
    }
}
