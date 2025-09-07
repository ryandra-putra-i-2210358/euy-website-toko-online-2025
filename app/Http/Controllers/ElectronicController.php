<?php

namespace App\Http\Controllers;

use App\Models\Electronic;
use App\Models\ElectronicImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ElectronicController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $electronics = Electronic::withCount('images')->latest()->get();
        return view('admin.electronics.index', compact('electronics'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
         return view('admin.electronics.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'slug' => 'nullable|string',
            'price' => 'required|numeric',
            'price_coret' => 'required|numeric',
            'stock' => 'required|integer',
            'description' => 'nullable|string',
            'images' => 'nullable|array|max:10', // maksimal 10 file (boleh sesuaikan)
            'images.*' => 'image|mimes:jpeg,png,jpg|', // maksimal 8MB per gambar
        ]);


        $mainImage = $request->file('image');
        $mainImageName = time() . '_' . $mainImage->getClientOriginalName();
        $mainImage->move(public_path('image_electronics'), $mainImageName);

        $electronic = Electronic::create([
            'name' => $request->name,
            'slug' => $request->slug ?? Str::slug($request->name),
            'description' => $request->description,
            'price' => $request->price,
            'price_coret' => $request->price_coret,
            'stock' => $request->stock,
            'image' => 'image_electronics/' . $mainImageName
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $img) {
                $imgName = time() . '_' . $img->getClientOriginalName();
                $img->move(public_path('image_electronics'), $imgName);

                ElectronicImage::create([
                    'electronic_id' => $electronic->id,
                    'image' => 'image_electronics/' . $imgName
                ]);
            }
        }

         return redirect()->route('admin.electronics.index')->with('success', 'Data Electronic berhasil ditambahkan!');


        
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $electronic = Electronic::findOrFail($id);
        return view('admin.electronics.show', compact('electronic'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $electronic = Electronic::findOrFail($id);
        return view('admin.electronics.edit', compact('electronic'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $electronic = Electronic::findOrFail($id);

        $request->validate([
            'name' => 'required|string',
            'slug' => 'nullable|string',
            'price' => 'required|numeric',
            'price_coret' => 'required|numeric',
            'stock' => 'required|integer',
            'description' => 'nullable|string',
            'images' => 'nullable|array|max:10', // maksimal 10 file (boleh sesuaikan)
            'images.*' => 'image|mimes:jpeg,png,jpg|', // maksimal 8MB per gambar
        ]);

        if ($request->hasFile('image')) {

            if ($electronic->image && file_exists(public_path($electronic->image))) {
                unlink(public_path($electronic->image));
            }

            $mainImage = $request->file('image');
            $mainImageName = time() . '_' . $mainImage->getClientOriginalName();
            $mainImage->move(public_path('image_electronics'), $mainImageName);
            $electronic->image = 'image_electronics/' . $mainImageName;
        }

        $electronic->update([
            'name' => $request->name,
            'slug' => $request->slug ?? Str::slug($request->name),
            'description' => $request->description,
            'price' => $request->price,
            'price_coret' => $request->price_coret,
            'stock' => $request->stock,
            'image' => $electronic->image, // tambahkan ini
            
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $img) {
                $imgName = time() . '_' . $img->getClientOriginalName();
                $img->move(public_path('image_electronics'), $imgName);

               ElectronicImage::create([
                    'electronic_id' => $electronic->id,
                    'image' => 'image_electronics/' . $imgName
                ]);
            }
        }

        return redirect()->route('admin.electronics.index')->with('success', 'Data Electronic berhasil diperbarui!');
        


    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $electronic = Electronic::findOrFail($id);

         foreach ($electronic->images as $image) {
            if ($image->image && file_exists(public_path($image->image))) {
                unlink(public_path($image->image));
            }
            $image->delete();
        }

        // Hapus gambar utama
        if ($electronic->image && file_exists(public_path($electronic->image))) {
            unlink(public_path($electronic->image));
        }

        $electronic->delete();

        return redirect()->route('admin.electronics.index')->with('success', 'Data Electronic berhasil dihapus!');
    }

    public function deleteImage(ElectronicImage $image)
    {
        if ($image->image && file_exists(public_path($image->image))) {
            unlink(public_path($image->image));
        }

        $image->delete();

        return back()->with('success', 'Gambar berhasil dihapus.');
    }
    
}
