<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Termwind\Components\Hr;

class AuthController extends Controller
{

    public  function Login(Request $request): RedirectResponse
    {

        $credentials = $request->validate([

            'email' => ['required', 'email'],
            'password' => ['required'],
            
        ]);
 
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
             $user= Auth::user();

            $user->last_login = now();
                  $user->save();
            $role = $user->role;

                  if ($role==="admin"){

                    return redirect()->route('admin.dashboard');

            }
            elseif($role==="user"){

             return redirect()->route('user.blog');

                       }

           }
        return back()->withErrors([
            'email' => 'try again.',
        ])->onlyInput('email');
    }

    public function register(Request $request)
    {
          
        //this is for validation procces

        $validate = $request->validate([
           'name'=>[ 'required', 'string', 'max: 100' ],
           'email'=>['required', 'email','unique:users,email'],
           'password'=>['required','min:6','confirmed']
        ]);

        //user creation procces

        $user = user::create([
       'name' => $validate['name'],
       'email' => $validate['email'],
       'password'=> Hash::make($validate["password"]),
        ]);

        // Login after registration

          Auth::login($user); 
          return redirect()->route('user.blog');
    }

    public function logout(Request $request)
    {

        Auth::guard('web')->logout();

           $request->session()->invalidate();

           $request->session()->regenerateToken();

           return redirect('/');


    }

}
