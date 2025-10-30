<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    { $title = "J ECO CEYLON | ContactUs  ";
        return view('royalwingsviews.contactus')->with('title', $title);
    }
}
