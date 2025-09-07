<?php

namespace App\Http\Controllers;

use App\Models\Medicane;
use App\Models\MedicaneImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MedicaneController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $medicanes = Medicane::withCount('images')->latest()->get();
        return view('admin.medicanes.index', compact('medicanes'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
         return view('admin.medicanes.create');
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
        $mainImage->move(public_path('image_medicanes'), $mainImageName);


        $medicane = Medicane::create([
            'name' => $request->name,
            'slug' => $request->slug ?? Str::slug($request->name),
            'description' => $request->description,
            'price' => $request->price,
            'price_coret' => $request->price_coret,
            'stock' => $request->stock,
            'image' => 'image_medicanes/' . $mainImageName
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $img) {
                $imgName = time() . '_' . $img->getClientOriginalName();
                $img->move(public_path('image_medicanes'), $imgName);

                MedicaneImage::create([
                    'medicane_id' => $medicane->id,
                    'image' => 'image_medicanes/' . $imgName
                ]);
            }
        }
        return redirect()->route('admin.medicanes.index')->with('success', 'Data Obat berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $medicane = Medicane::findOrFail($id);
        $medicane->load('images');
        return view('admin.medicanes.show', compact('medicane'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $medicane = Medicane::findOrFail($id);
        
        $medicane->load('images');
        return view('admin.medicanes.edit', compact('medicane'));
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
        $medicane = Medicane::findOrFail($id);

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

            if ($medicane->image && file_exists(public_path($medicane->image))) {
                unlink(public_path($medicane->image));
            }

            $mainImage = $request->file('image');
            $mainImageName = time() . '_' . $mainImage->getClientOriginalName();
            $mainImage->move(public_path('image_medicanes'), $mainImageName);
            $medicane->image = 'image_medicanes/' . $mainImageName;
        }

         $medicane->update([
            'name' => $request->name,
            'slug' => $request->slug ?? Str::slug($request->name),
            'description' => $request->description,
            'price' => $request->price,
            'price_coret' => $request->price_coret,
            'stock' => $request->stock,
            
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $img) {
                $imgName = time() . '_' . $img->getClientOriginalName();
                $img->move(public_path('image_medicanes'), $imgName);

               MedicaneImage::create([
                    'medicane_id' => $medicane->id,
                    'image' => 'image_medicanes/' . $imgName
                ]);
            }
        }
         return redirect()->route('admin.medicanes.index')->with('success', 'Data Obat berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
         $medicane = Medicane::findOrFail($id);

         foreach ($medicane->images as $image) {
            if ($image->image && file_exists(public_path($image->image))) {
                unlink(public_path($image->image));
            }
            $image->delete();
        }

        // Hapus gambar utama
        if ($medicane->image && file_exists(public_path($medicane->image))) {
            unlink(public_path($medicane->image));
        }

        $medicane->delete();

        return redirect()->route('admin.medicanes.index')->with('success', 'Data Obat berhasil dihapus!');
    }

    public function deleteImage(MedicaneImage $image)
    {
        if ($image->image && file_exists(public_path($image->image))) {
            unlink(public_path($image->image));
        }

        $image->delete();

        return back()->with('success', 'Gambar berhasil dihapus.');
    }
    
}
