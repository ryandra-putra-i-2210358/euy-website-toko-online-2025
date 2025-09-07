<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Team;
use App\Models\TeamSkill;
use App\Models\TeamEducation;
use App\Models\TeamImage;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Team::with(['skills', 'educations', 'images' => function ($query) {
            $query->where('type', 'certificate');
        }])->get();

        return view('admin.teams.index', compact('teams'));
    }

    public function create()
    {
        return view('admin.teams.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'nullable|email|unique:teams',
            'as_work' => 'required',
            'description' => 'nullable',
            'umur' => 'required|integer',
            'image' => 'required|image|mimes:jpeg,png,jpg',
        ]);

        // Upload image utama
        $imagePath = $this->uploadImage($request->file('image'));

        $team = Team::create([
            'name' => $request->name,
            'email' => $request->email,
            'as_work' => $request->as_work,
            'description' => $request->description,
            'umur' => $request->umur,
            'image' => $imagePath,
        ]);

        // Simpan skill (bisa array input)
        if ($request->skills) {
            foreach ($request->skills as $skill) {
                TeamSkill::create([
                    'team_id' => $team->id,
                    'skill_name' => $skill['name'],
                    'level' => $skill['level'] ?? null,
                ]);
            }
        }

        // Simpan pendidikan
        if ($request->educations) {
            foreach ($request->educations as $edu) {
                TeamEducation::create([
                    'team_id' => $team->id,
                    'school_name' => $edu['school'],
                    'degree' => $edu['degree'],
                    'year' => $edu['year'],
                ]);
            }
        }

        // Simpan image tambahan (piagam)
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $img) {
                $imgPath = $this->uploadImage($img);
                TeamImage::create([
                    'team_id' => $team->id,
                    'image' => $imgPath,
                    'type' => 'certificate', // bisa juga 'photo'
                ]);
            }
        }

        return redirect()->route('admin.teams.index')->with('success', 'Team berhasil ditambahkan.');
    }


    public function update(Request $request, $id)
    {
        $team = Team::with(['skills', 'educations', 'images'])->findOrFail($id);

        $request->validate([
            'name' => 'required',
            'email' => 'nullable|email|unique:teams,email,' . $team->id,
            'as_work' => 'required',
            'description' => 'nullable',
            'umur' => 'required|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg',
        ]);

        // Ganti image utama jika ada
        if ($request->hasFile('image')) {
            // Hapus gambar lama
            if ($team->image && file_exists(public_path($team->image))) {
                unlink(public_path($team->image));
            }

            // Upload baru
            $imagePath = $this->uploadImage($request->file('image'));
            $team->image = $imagePath;
        }

        // Update field utama
        $team->update([
            'name' => $request->name,
            'email' => $request->email,
            'as_work' => $request->as_work,
            'description' => $request->description,
            'umur' => $request->umur,
            'image' => $team->image,
        ]);

        // -------------------
        // Update Skills
        // -------------------
        $team->skills()->delete(); // hapus semua dulu
        if ($request->skills) {
            foreach ($request->skills as $skill) {
                TeamSkill::create([
                    'team_id' => $team->id,
                    'skill_name' => $skill['name'],
                    'level' => $skill['level'] ?? null,
                ]);
            }
        }

        // -------------------
        // Update Educations
        // -------------------
        $team->educations()->delete(); // hapus semua dulu
        if ($request->educations) {
            foreach ($request->educations as $edu) {
                TeamEducation::create([
                    'team_id' => $team->id,
                    'school_name' => $edu['school'],
                    'degree' => $edu['degree'],
                    'year' => $edu['year'],
                ]);
            }
        }

        // -------------------
        // Tambah Gambar Tambahan (piagam)
        // -------------------
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $img) {
                $imgPath = $this->uploadImage($img);
                TeamImage::create([
                    'team_id' => $team->id,
                    'image' => $imgPath,
                    'type' => 'certificate',
                ]);
            }
        }

        return redirect()->route('admin.teams.index')->with('success', 'Data team berhasil diperbarui.');
    }


    public function show($id)
    {
        $team = Team::with(['skills', 'educations', 'images'])->findOrFail($id);
        return view('admin.teams.show', compact('team'));
    }
    
    public function edit($id)
    {
        $team = Team::with(['skills', 'educations', 'images'])->findOrFail($id);
        return view('admin.teams.edit', compact('team'));
    }

    public function destroy($id)
    {
        $team = Team::findOrFail($id);

        // Hapus gambar utama
        if ($team->image && file_exists(public_path($team->image))) {
            unlink(public_path($team->image));
        }

        // Hapus gambar tambahan
        foreach ($team->images as $img) {
            if (file_exists(public_path($img->image))) {
                unlink(public_path($img->image));
            }
            $img->delete();
        }

        // Hapus relasi
        $team->skills()->delete();
        $team->educations()->delete();

        $team->delete();

        return redirect()->route('admin.teams.index')->with('success', 'Data team dihapus.');
    }

    private function uploadImage($file)
    {
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('about_image'), $filename);
        return 'about_image/' . $filename;
    }
}
