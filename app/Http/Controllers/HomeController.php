<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class HomeController extends Controller
{
    public function index()
    {    $title = "J ECO CEYLON | Home  ";

        $tourpackages =File::get(public_path('tours.json'));
        $tours = json_decode($tourpackages, true);

        $topDestinationsData = File::get(public_path('images.json'));
        $destination = json_decode($topDestinationsData, true);

        $selectedTourshome = Package::whereIn('id', [70, 62, 51])->get();
        //$selectedTourshome = collect($tours)->whereIn('id', [1, 6, 8])->values()->all();
        $topDestinations = $destination['topDestinations'];

        $packages =Package::latest()->get();

        return view('royalwingsviews.index', compact('tours','selectedTourshome','topDestinations','packages')) ->with('title', $title);

     
    }
    public function terms()
    { $title = "J ECO CEYLON | Terms & Conditions  ";
        return view('royalwingsviews.termsandconditions')->with('title', $title);
    }

    public function blogview()
    {    $blogs = Blog::all(); // fetch all blogs
       

        $title = "J ECO CEYLON | Blog  ";
        return view('royalwingsviews.blog',compact('blogs'))->with('title', $title);
    }
    public function cultureview()
    {   $title = "J ECO CEYLON | Culture  ";
        return view('royalwingsviews.culture')->with('title', $title);
    }
    public function hostoricalview()
    {   $title = "J ECO CEYLON | Historical  ";
        return view('royalwingsviews.historical')->with('title', $title);
    }
    public function natureview()
    {   $title = "J ECO CEYLON | Nature  ";
        return view('royalwingsviews.nature')->with('title', $title);
    }
    public function wildlifeview()
    {   $title = "J ECO CEYLON | Wild Life  ";
        return view('royalwingsviews.wildlife')->with('title', $title);
    }
    public function beachview()
    {   $title = "J ECO CEYLON | Beach  ";
        return view('royalwingsviews.beach')->with('title', $title);
    }
  

}
