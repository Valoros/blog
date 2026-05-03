<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('register');
    }

    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        if (!Auth::attempt($request->only('email', 'password'))) {
            return redirect('/login')->with('error', 'Неверный данные');
        }

        $user = Auth::user();

        return redirect()->route('showDashboard')->with('success', 'Вход выполнен успешно');
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users,email', 
            'password' => 'required|min:6',    
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        Auth::login($user);

        return redirect()->route('showDashboard')->with('success', 'Вы успешно зарегистрировались, войдите в аккаунт');
    }

    public function showDashboard()
    {
        return view('dashboard');
    }
}
