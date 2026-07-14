<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function index()
    {
        return view('auth.register');
    }

    public function create(Request $request)
    {

        $validated = $request->validate([
            'name' => 'string | required | max:255',
            'email' => 'email | required | unique:users,email',
            'password' => 'required | min:8 | confirmed'
        ]);

        $user = new User();

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->password = Hash::make($validated['password']);

        $user->save();

        return redirect('/login');

    }

    public function showLogin()
    {
        return view('auth.login');
    }

  public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if(Auth::attempt($credentials)){
            return redirect('/dashboard');
        }

        return back()->withErrors([
            'email' => 'E-mail ou senha incorretos.',
        ])-> onlyInput('email');

    }
}
