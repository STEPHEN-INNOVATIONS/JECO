<?php

namespace App\Http\Controllers;

use App\Helpers\ActivityLog;
use App\Models\Booking;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingCreatedMail;



class BookingController extends Controller
{
    public function index()
    {
     
      
    $title = "J ECO CEYLON | Booking";

    // Fetch all packages from the packages table
    $packages = Package::all();

    return view('royalwingsviews.book', compact('title', 'packages'));
        
        
        
    }
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:10',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:15',
            'gender' => 'required|string',
            'dob' => 'required|date',
            'destination' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'address1' => 'required|string|max:255',
            'address2' => 'nullable|string|max:255',
            'packages' => 'required|string|max:255'
        ]);
    
        $booking = Booking::create($validatedData);
    
        if ($booking) {
        
            Mail::to('jecceylon@gmail.com')->send(new BookingCreatedMail($booking));
        
            
            if (Auth::check()) {
                ActivityLog::createActivity(Auth::id(), 'New Booking Added');
            }
        
            return redirect('/')
                ->with('success', 'Booking created successfully! Email sent.');
        }
        
    }

    
}
