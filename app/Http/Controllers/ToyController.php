<?php

namespace App\Http\Controllers;
use Illuminate\Support\Str;
use App\Models\Toy;
use App\Models\ToyImage;
use Illuminate\Http\Request;

class ToyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $toys = Toy::withCount('images')->latest()->get();
        return view('admin.toys.index', compact('toys'));
    }
    

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.toys.create');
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
        $mainImage->move(public_path('image_toys'), $mainImageName);

        $toy = Toy::create([
            'name' => $request->name,
            'slug' => $request->slug ?? Str::slug($request->name),
            'description' => $request->description,
            'price' => $request->price,
            'price_coret' => $request->price_coret,
            'stock' => $request->stock,
            'image' => 'image_toys/' . $mainImageName
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $img) {
                $imgName = time() . '_' . $img->getClientOriginalName();
                $img->move(public_path('image_toys'), $imgName);

                ToyImage::create([
                    'toy_id' => $toy->id,
                    'image' => 'image_toys/' . $imgName
                ]);
            }
        }

        return redirect()->route('admin.toys.index')->with('success', 'Data Toy berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $toy = Toy::findOrFail($id);
        $toy->load('images');
        return view('admin.toys.show', compact('toy'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $toy = Toy::findOrFail($id);
        
        $toy->load('images');
        return view('admin.toys.edit', compact('toy'));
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
        $toy = Toy::findOrFail($id);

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

            if ($toy->image && file_exists(public_path($toy->image))) {
                unlink(public_path($toy->image));
            }

            $mainImage = $request->file('image');
            $mainImageName = time() . '_' . $mainImage->getClientOriginalName();
            $mainImage->move(public_path('image_toys'), $mainImageName);
            $toy->image = 'image_toys/' . $mainImageName;
        }

        $toy->update([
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
                $img->move(public_path('image_toys'), $imgName);

               ToyImage::create([
                    'toy_id' => $toy->id,
                    'image' => 'image_toys/' . $imgName
                ]);
            }
        }

        return redirect()->route('admin.toys.index')->with('success', 'Data Pet berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
         $toy = Toy::findOrFail($id);

         foreach ($toy->images as $image) {
            if ($image->image && file_exists(public_path($image->image))) {
                unlink(public_path($image->image));
            }
            $image->delete();
        }

        // Hapus gambar utama
        if ($toy->image && file_exists(public_path($toy->image))) {
            unlink(public_path($toy->image));
        }

        $toy->delete();

        return redirect()->route('admin.toys.index')->with('success', 'Data Toys berhasil dihapus!');
    }

    public function deleteImage(ToyImage $image)
    {
        if ($image->image && file_exists(public_path($image->image))) {
            unlink(public_path($image->image));
        }

        $image->delete();

        return back()->with('success', 'Gambar berhasil dihapus.');
    }
    
}
