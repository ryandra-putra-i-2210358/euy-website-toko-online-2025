<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// class CustomerAuthController extends Controller
// {
//     public function login(Request $request)
//     {
//         $credentials = $request->validate([
//             'email'    => 'required|email',
//             'password' => 'required'
//         ]);

//         if (Auth::guard('customer')->attempt($credentials)) {
//             $request->session()->regenerate();
//             return redirect()->intended('/dashboard-customer'); // ganti dengan route tujuan setelah login
//         }

//         return back()->withErrors([
//             'email' => 'Email atau password salah.',
//         ])->onlyInput('email');
//     }

//     public function logout(Request $request)
//     {
//         Auth::guard('customer')->logout();

//         $request->session()->invalidate();
//         $request->session()->regenerateToken();

//         return redirect('/');
//     }
// }
