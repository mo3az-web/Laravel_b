<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class UserController extends Controller
{
    public function index()
    {
        $users = User::all(); 
        return view('user.blog', compact('users'));
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('user.profile', compact('user'));
    }

     public function personalProfile()
    {
        $user = auth()->user();
        return view('user.personalProfile', compact('user'));
    }

    

    public function editProfile()
{
    $user = auth()->user();
    return view('user.editProfile', compact('user'));
}


public function updateProfile(Request $request)
{
    $user = auth()->user();


    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:users,email,'.$user->id,
    ]);

    $user->name = $request->name;
    $user->email = $request->email;
    $user->save();

    return redirect()->route('user.personalProfile')->with('success', 'Profile updated successfully!');
}
    
    
}
