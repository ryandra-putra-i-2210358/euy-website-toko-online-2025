<?php

namespace App\Http\Controllers;

use App\Models\Electronic;
use App\Models\Fashion;
use App\Models\FruitImage;
use App\Models\Fruit;
use App\Models\Medicane;
use App\Models\Pet;
use App\Models\SliderImage;
use App\Models\Toy;
use App\Models\Team;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $fruits = Fruit::with('images')->latest()->get();
        $fashions = Fashion::with('images')->latest()->get();
        $electronics = Electronic::with('images')->latest()->get();
        $pets = Pet::with('images')->latest()->get();
        $toys = Toy::with('images')->latest()->get();
        $medicanes = Medicane::with('images')->latest()->get();
        $sliders = SliderImage::all();
        
        return view('home.imah', compact('fruits', 'fashions', 'electronics', 'pets', 'toys', 'medicanes', 'sliders'));
    }
    
    public function showFruit($slug)
    {
        $fruit = Fruit::with('images')->where('slug', $slug)->firstOrFail();
        return view('home.fruits.detail', compact('fruit'));
    }
    public function showFashion($slug)
    {
        $fashion = Fashion::with('images')->where('slug', $slug)->firstOrFail();
        return view('home.fashions.detail', compact('fashion'));
    }
    public function showElectronic($slug)
    {
        $electronic = Electronic::with('images')->where('slug', $slug)->firstOrFail();
        return view('home.electronics.detail', compact('electronic'));
    }
    public function showPet($slug)
    {
        $pet = Pet::with('images')->where('slug', $slug)->firstOrFail();
        return view('home.pets.detail', compact('pet'));
    }
    public function showToy($slug)
    {
        $toy = Toy::with('images')->where('slug', $slug)->firstOrFail();
        return view('home.toys.detail', compact('toy'));
    }
    public function showMedicane($slug)
    {
        $medicane = Medicane::with('images')->where('slug', $slug)->firstOrFail();
        return view('home.medicanes.detail', compact('medicane'));
    }


    public function about()
    {
        $teams = Team::all();
        return view('home.about', compact('teams'));
    }
    public function showTeam($id)
    {
        $team = Team::with(['skills', 'educations', 'certificates'])->findOrFail($id);
        return view('home.team_show.detail', compact('team'));
    }
    
    
    
    

    public function contact()
    {
        return view('home.contact');
    }
    public function sign()
    {
        return view('home.sign');
    }
    public function registeruser()
    {
        return view('home.registeruser');
    }
}
