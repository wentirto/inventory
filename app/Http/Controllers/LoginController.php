<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    public function login()
    {
        if (Auth::check()) {
            return redirect()->route('index');
        } else {
            return view('auth.login');
        }
    }

    public function actionlogin(Request $request)
    {
        $credentials = [

            'email' => $request->input('email'),

            'password' => $request->input('password'),

        ];

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            // Berikan response sukses ke JS
            return response()->json(['success' => true], 200);
        }
        // Berikan response gagal ke JS
        return response()->json(['message' => 'Email atau password salah!'], 401);
    }

    public function actionlogout()
    {
        Auth::logout();
        return redirect('/');
    }
}
