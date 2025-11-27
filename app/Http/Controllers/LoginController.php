<?php

namespace App\Http\Controllers;

use \App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLogin(){
        if (Auth::check()) {
            return redirect('/dashboard');
        }else{
            return view('/login');
        }
    }

    public function actionLogin(Request $request){
        $data = [
            'username' => $request->username,
            'password' => $request->password,
        ];

        if (Auth::attempt($data)) {
            return redirect('/dashboard')->with('success', 'Login Berhasil');
        }else {
            return redirect('/')->with('error', 'Login Gagal !!, Email atau Password yang Anda masukan salah');
        }
    }

    public function actionLogout(){
        Auth::logout();
        return redirect('/')->with('success', 'Anda Berhasil Logout');
    }

    public function showRegister()
    {
        if (Auth::check()) return redirect('/dashboard');
        return view('auth.kasir.register'); // resources/views/register/register.blade.php
    }

    public function actionRegister(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:50|unique:users,username',
            'email'    => 'required|email|max:100|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'username' => $request->username,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')->with('success', 'Akun pelanggan berhasil dibuat. Silakan login.');
    }
}
