<?php

namespace App\Http\Controllers;

use App\Models\Fruit;
use App\Models\FruitImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FruitController extends Controller
{
    public function index()
    {
        $fruits = Fruit::withCount('images')->latest()->get();
        return view('admin.fruits.index', compact('fruits'));
    }

    public function create()
    {
        return view('admin.fruits.create');
    }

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

        // Simpan gambar utama
        $mainImage = $request->file('image');
        $mainImageName = time() . '_' . $mainImage->getClientOriginalName();
        $mainImage->move(public_path('image_fruits'), $mainImageName);

        $fruit = Fruit::create([
            'name' => $request->name,
            'slug' => $request->slug ?? Str::slug($request->name),
            'description' => $request->description,
            'price' => $request->price,
            'price_coret' => $request->price_coret,
            'stock' => $request->stock,
            'image' => 'image_fruits/' . $mainImageName
        ]);

        // Simpan gambar tambahan (jika ada)
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $img) {
                $imgName = time() . '_' . $img->getClientOriginalName();
                $img->move(public_path('image_fruits'), $imgName);

                FruitImage::create([
                    'fruit_id' => $fruit->id,
                    'image' => 'image_fruits/' . $imgName
                ]);
            }
        }

        return redirect()->route('admin.fruits.index')->with('success', 'Data buah berhasil ditambahkan!');
    }

    public function show(Fruit $fruit)
    {
        $fruit->load('images');
        return view('admin.fruits.show', compact('fruit'));
    }

    public function edit(Fruit $fruit)
    {
        $fruit->load('images');
        return view('admin.fruits.edit', compact('fruit'));
    }

    public function update(Request $request, Fruit $fruit)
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

        // Update gambar utama jika ada
        if ($request->hasFile('image')) {
            if ($fruit->image && file_exists(public_path($fruit->image))) {
                unlink(public_path($fruit->image));
            }

            $mainImage = $request->file('image');
            $mainImageName = time() . '_' . $mainImage->getClientOriginalName();
            $mainImage->move(public_path('image_fruits'), $mainImageName);
            $fruit->image = 'image_fruits/' . $mainImageName;
        }

        $fruit->update([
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
                $img->move(public_path('image_fruits'), $imgName);

                FruitImage::create([
                    'fruit_id' => $fruit->id,
                    'image' => 'image_fruits/' . $imgName
                ]);
            }
        }

        return redirect()->route('admin.fruits.index')->with('success', 'Data buah berhasil diperbarui!');
    }

    public function destroy(Fruit $fruit)
    {
        // Hapus semua gambar tambahan
        foreach ($fruit->images as $image) {
            if ($image->image && file_exists(public_path($image->image))) {
                unlink(public_path($image->image));
            }
            $image->delete();
        }

        // Hapus gambar utama
        if ($fruit->image && file_exists(public_path($fruit->image))) {
            unlink(public_path($fruit->image));
        }

        $fruit->delete();

        return redirect()->route('admin.fruits.index')->with('success', 'Data buah berhasil dihapus!');
    }

    public function deleteImage(FruitImage $image)
    {
        if ($image->image && file_exists(public_path($image->image))) {
            unlink(public_path($image->image));
        }

        $image->delete();

        return back()->with('success', 'Gambar berhasil dihapus.');
    }
}
