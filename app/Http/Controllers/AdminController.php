<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // Tampilkan form login admin
    public function showLoginForm()
    {
        return view('admin.login');
    }

    // Proses login admin
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'pass' => 'required|string|min:6',
        ]);

        // Auth::attempt default pakai kolom 'password'
        if (Auth::guard('admin')->attempt(['email' => $request->email, 'password' => $request->pass])) {
            // Berhasil login
            return redirect()->route('admin.dashboard');
        }

        // Gagal login
        return back()->withErrors(['email' => 'Email atau password salah']);
    }

    // Logout admin
    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login');
    }

    // Dashboard admin
    public function dashboard()
    {
        $admin = Auth::guard('admin')->user();
        return view('admin.dashboard', ['admin' => $admin]);
    }

    public function count()
    {
        $jumlahCustomer = Customer::count(); // jika semua user adalah customer
        // atau, jika ada role: User::where('role', 'customer')->count();

        return view('admin.dashboard', compact('jumlahCustomer'));
    }
    
}