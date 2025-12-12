<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{

////

       public function showUsers()
    {
        $users = User::all();  
        return view('admin.usersControl', compact('users'));
    }
     public function usersControl()
    {
        
        $users = User::all();

        
        return view('admin.usersControl', compact('users'));
    }

////

    public function destroy($id)
{
    $user = User::findOrFail($id);
    $user->delete();

    return redirect()->route('admin.usersControl')
                     ->with('success', 'User deleted successfully');
}


public function edit($id)
{
    $user = User::findOrFail($id);
    return view('admin.editUsersProfiles', compact('user'));
}

public function update(Request $request, $id)
{
    $user = User::findOrFail($id);

    $request->validate([
        'name'  => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'role'  => 'required|in:admin,user',
    ]);

    $user->update([
        'name'  => $request->name,
        'email' => $request->email,
        'role'  => $request->role,
    ]);

    return redirect()
        ->route('admin.usersControl')
        ->with('success', 'User updated successfully');
}

}
