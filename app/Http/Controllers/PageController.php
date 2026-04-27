<?php

namespace App\Http\Controllers;

use App\Models\RoomType;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $roomTypes = RoomType::all()->take(3);
        return view('home', compact('roomTypes'));
    }

    public function rooms()
    {
        $roomTypes = RoomType::all();
        return view('rooms.index', compact('roomTypes'));
    }

    public function roomDetails($slug)
    {
        $roomType = RoomType::where('slug', $slug)->with('reviews.user')->firstOrFail();
        return view('rooms.show', compact('roomType'));
    }

    public function about()
    {
        return view('about');
    }

    public function gallery()
    {
        return view('gallery');
    }

    public function contact()
    {
        return view('contact');
    }

    public function faq()
    {
        return view('faq');
    }
}
