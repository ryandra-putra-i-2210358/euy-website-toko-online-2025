<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    function index(){
        return view('admin.login');
    }
    function login(Request $request){

        $request->validate([
            'email' => 'required',
            'password' => 'reqired',
        ],[
            'email.required' => 'Email Wajib Di isi',
            'password.required' => 'Password Wajib Di isi',
        ]);

        $infologin = [
            'email' => $request->email,
            'password' => $request->password,
        ];

        if(Auth::attempt($infologin)){
            return "Login Succes";
        }else{
            return redirect()->route('auth')->withErrors('Email Atau Password Salah');
        }
        
    }
}
