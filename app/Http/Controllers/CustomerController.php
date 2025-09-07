<?php

namespace App\Http\Controllers;

use App\Mail\AuthMailCustomer;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function sign()
    {
        return view('home.sign'); // Sesuaikan dengan nama view login kamu
    }

    public function index()
    {
        return view('customer.dashboard');
    }
    // REGISTER
    public function register(Request $request)
    {
        $verify_key = Str::random(100);

        $request->validate([
            'name'              => 'required|string|min:5|max:255',
            'email'             => 'required|email|unique:customers,email',
            'password'          => 'required|min:6|confirmed',
            'phone'             => 'required|string|min:6|max:20',
            'address'           => 'required|string',
            'profile'           => 'nullable|image|file',
            'terms'             => 'accepted',
        ],[
            'name.required' => 'Nama Wajib Diisi',
            'email.required' => 'Email Wajib Diisi',
            'password.required' => 'Password Wajib Diisi',
            'phone.required' => 'Nomor HP Wajib Diisi',
            'address.required' => 'Alamat Wajib Diisi',
        ]);

        $nama_gambar = null;
        if ($request->hasFile('profile')) {
            $gambar_file = $request->file('profile');
            $nama_gambar = date('ymdhis') . '.' . $gambar_file->getClientOriginalExtension();
            $gambar_file->move(public_path('picture/accounts'), $nama_gambar);
        }

        $customer = Customer::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // hash!
            'phone' => $request->phone,
            'address' => $request->address,
            'verify_key' => $verify_key,
            'profile' => $nama_gambar,
        ]);

        // kirim email
        Mail::to($customer->email)->send(new AuthMailCustomer([
            'name' => $customer->name,
            'role' => 'Customer',
            'website' => 'https://euystore.com',
            'datetime' => now()->setTimezone('Asia/Jakarta')->format('d-m-Y H:i:s'),
            'url' => route('verify', ['key' => $customer->verify_key]),

        ]));

        // Mail::to($customer->email)->send(new AuthMailCustomer($details));

        return redirect()->route('sign')->with('success', 'Link verifikasi telah dikirim ke email Anda.');
    }

    // LOGIN
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        $customer = Customer::where('email', $request->email)->first();

        if (!$customer || !Hash::check($request->password, $customer->password)) {
            return back()->withErrors(['email' => 'Email atau password salah']);
        }

        if ($customer->email_verified_at === null) {
            return back()->withErrors(['email' => 'Akun belum diverifikasi. Cek email Anda.']);
        }
        // Login pakai guard
        Auth::guard('customer')->login($customer);
        return redirect()->route('customer.dashboard')->with('success', 'Selamat datang, ' . $customer->name);
    }

    // LOGOUT
    public function logout(Request $request)
    {
        Auth::guard('customer')->logout();
        

        return redirect()->route('sign')->with('success', 'Anda telah logout.');
    }

    // VERIFIKASI EMAIL
    public function verify($verify_key)
    {
        $customer = Customer::where('verify_key', $verify_key)->first();

        if (!$customer) {
            return redirect()->route('sign')->with('error', 'Link verifikasi tidak valid.');
        }

        $customer->email_verified_at = now();
        $customer->verify_key = null;
        $customer->save();

        return redirect()->route('sign')->with('success', 'Email berhasil diverifikasi, silakan login.');
    }
    public function showRegisterForm()
    {
        return view('home.registeruser'); // Ganti dengan nama file blade kamu
    }

    


}
