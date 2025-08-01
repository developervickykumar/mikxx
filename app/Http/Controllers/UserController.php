<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('role')->get();
        $roles = Role::all();
        return view('users.index', compact('users', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'dob' => 'nullable|date',
            'gender' => 'nullable|in:Male,Female,Other',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'contact' => 'nullable|string|max:20',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'user_type' => 'nullable|string',
            'is_admin' => 'nullable|boolean',
        ]);

        User::create([
            'name' => $request->name,
            'dob' => $request->dob,
            'gender' => $request->gender,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'contact' => $request->contact,
            'state' => $request->state,
            'country' => $request->country,
            'user_type' => $request->user_type,
            'is_admin' => $request->is_admin ?? 0,
        ]);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'dob' => 'nullable|date',
            'gender' => 'nullable|in:Male,Female,Other',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'contact' => 'nullable|string|max:20',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'user_type' => 'nullable|string',
            'is_admin' => 'nullable|boolean',
        ]);

        $user->update($request->only('name', 'dob', 'gender', 'email', 'contact', 'state', 'country', 'user_type', 'is_admin'));

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function assignRole(Request $request, User $user)
    {
        $request->validate(['role_id' => 'required|exists:roles,id']);
        $user->role_id = $request->role_id;
        $user->save();
        return redirect()->route('users.index')->with('success', 'Role assigned successfully.');
    }
}
