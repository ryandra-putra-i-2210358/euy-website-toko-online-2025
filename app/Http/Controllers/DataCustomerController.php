<?php

namespace App\Http\Controllers;

use App\Models\DataCustomer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class DataCustomerController extends Controller
{
    public function index()
    {
        $customers = DataCustomer::all();
        return view('admin.datacustomer.index', compact('customers'));
    }

    public function create()
    {
        return view('admin.datacustomer.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|unique:data_customers,email',
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'status'  => 'nullable|string',
            'photo'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $photoName = null;
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $photoName = time() . '_' . $photo->getClientOriginalName();
            $photo->move(public_path('image_customer'), $photoName);
        }

        DataCustomer::create([
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'address' => $request->address,
            'status'  => $request->status,
            'photo'   => $photoName,
        ]);

        return redirect()->route('admin.datacustomer.index')->with('success', 'Data customer berhasil ditambahkan');
    }

    public function edit($id)
    {
        $customer = DataCustomer::findOrFail($id);
        return view('admin.datacustomer.edit', compact('customer'));
    }

    public function update(Request $request, $id)
    {
        $customer = DataCustomer::findOrFail($id);

        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|unique:data_customers,email,' . $id,
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'status'  => 'nullable|string',
            'photo'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $photoName = $customer->photo;
        if ($request->hasFile('photo')) {
            // Hapus foto lama
            if ($photoName && File::exists(public_path('image_customer/' . $photoName))) {
                File::delete(public_path('image_customer/' . $photoName));
            }

            // Simpan foto baru
            $photo = $request->file('photo');
            $photoName = time() . '_' . $photo->getClientOriginalName();
            $photo->move(public_path('image_customer'), $photoName);
        }

        $customer->update([
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'address' => $request->address,
            'status'  => $request->status,
            'photo'   => $photoName,
        ]);

        return redirect()->route('admin.datacustomer.index')->with('success', 'Data customer berhasil diupdate');
    }

    public function delete($id)
    {
        $customer = DataCustomer::findOrFail($id);

        // Hapus foto jika ada
        if ($customer->photo && File::exists(public_path('image_customer/' . $customer->photo))) {
            File::delete(public_path('image_customer/' . $customer->photo));
        }

        $customer->delete();

        return back()->with('success', 'Data customer berhasil dihapus');
    }
}
