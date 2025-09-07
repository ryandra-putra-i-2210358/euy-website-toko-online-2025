<?php

namespace App\Http\Controllers;

// use App\Http\Controllers\Controller;


use App\Models\Admin;
use App\Models\Customer;
use Illuminate\Http\Request;

class UserAllController extends Controller
{
    public function index()
    {
        $admins = Admin::all();
        $customers = Customer::all();

        return view('admin.userall.index', compact('admins', 'customers'));
    }

    public function destroyAdmin($id)
    {
        Admin::destroy($id);
        return back()->with('success', 'Admin deleted.');
    }

    public function destroyCustomer($id)
    {
        Customer::destroy($id);
        return back()->with('success', 'Customer deleted.');
    }
    // ADMIN
    public function editAdmin($id)
    {
        $admin = Admin::findOrFail($id);
        return view('admin.userall.edit_admin', compact('admin'));
    }

    public function updateAdmin(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
        ]);

        $admin = Admin::findOrFail($id);
        $admin->update($request->only('name', 'email'));

        return redirect()->route('admin.userall')->with('success', 'Admin updated successfully.');
    }

    // CUSTOMER
    public function editCustomer($id)
    {
        $customer = Customer::findOrFail($id);
        return view('admin.userall.edit_customer', compact('customer'));
    }

    public function updateCustomer(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
        ]);

        $customer = Customer::findOrFail($id);
        $customer->update($request->only('name', 'email'));

        return redirect()->route('admin.userall')->with('success', 'Customer updated successfully.');
    }

    public function upgradeRole($id)
    {
        $user = Customer::findOrFail($id);
        $user->role = 'admin';
        $user->save();

        return redirect()->back()->with('success', 'Role berhasil diubah menjadi admin.');
    }

}
