<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Fashion;  
use App\Models\FashionImage;
use Illuminate\Support\Str;

class FashionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $fashions = Fashion::withCount('images')->latest()->get();
        return view('admin.fashions.index', compact('fashions'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.fashions.create');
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
        $mainImage->move(public_path('image_fashions'), $mainImageName);

        $fashion = Fashion::create([
            'name' => $request->name,
            'slug' => $request->slug ?? Str::slug($request->name),
            'description' => $request->description,
            'price' => $request->price,
            'price_coret' => $request->price_coret,
            'stock' => $request->stock,
            'image' => 'image_fashions/' . $mainImageName
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $img) {
                $imgName = time() . '_' . $img->getClientOriginalName();
                $img->move(public_path('image_fashions'), $imgName);

                FashionImage::create([
                    'fashion_id' => $fashion->id,
                    'image' => 'image_fashions/' . $imgName
                ]);
            }
        }

        return redirect()->route('admin.fashions.index')->with('success', 'Data Fashion berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $fashion = Fashion::findOrFail($id);

        $fashion->load('images');
        return view('admin.fashions.show', compact('fashion'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $fashion = Fashion::findOrFail($id);

        $fashion->load('images');
        return view('admin.fashions.edit', compact('fashion'));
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
        $fashion = Fashion::findOrFail($id);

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

            if ($fashion->image && file_exists(public_path($fashion->image))) {
                unlink(public_path($fashion->image));
            }

            $mainImage = $request->file('image');
            $mainImageName = time() . '_' . $mainImage->getClientOriginalName();
            $mainImage->move(public_path('image_fashions'), $mainImageName);
            $fashion->image = 'image_fashions/' . $mainImageName;
        }
        
        $fashion->update([
            'name' => $request->name,
            'slug' => $request->slug ?? Str::slug($request->name),
            'description' => $request->description,
            'price' => $request->price,
            'price_coret' => $request->price_coret,
            'stock' => $request->stock,
            
        ]);

        // Tambah gambar tambahan baru (jika ada)
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $img) {
                $imgName = time() . '_' . $img->getClientOriginalName();
                $img->move(public_path('image_fashions'), $imgName);

               FashionImage::create([
                    'fashion_id' => $fashion->id,
                    'image' => 'image_fashions/' . $imgName
                ]);
            }
        }

        return redirect()->route('admin.fashions.index')->with('success', 'Data Fashion berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $fashion = Fashion::findOrFail($id);

         foreach ($fashion->images as $image) {
            if ($image->image && file_exists(public_path($image->image))) {
                unlink(public_path($image->image));
            }
            $image->delete();
        }

        // Hapus gambar utama
        if ($fashion->image && file_exists(public_path($fashion->image))) {
            unlink(public_path($fashion->image));
        }

        $fashion->delete();

        return redirect()->route('admin.fashions.index')->with('success', 'Data Fashion berhasil dihapus!');
    }

    public function deleteImage(FashionImage $image)
    {
        if ($image->image && file_exists(public_path($image->image))) {
            unlink(public_path($image->image));
        }

        $image->delete();

        return back()->with('success', 'Gambar berhasil dihapus.');
    }
    
}
