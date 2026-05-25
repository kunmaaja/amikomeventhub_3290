<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Event;
use App\Models\Partner;

class HomeController extends Controller
{
   public function index(Request $request)
{
    $categories = Category::all();
    $partners   = Partner::all();

    $query = Event::with('category')
                  ->where('date', '>=', now())
                  ->orderBy('date', 'asc');

    if ($request->filled('category')) {
        $query->whereHas('category', function ($q) use ($request) {
            $q->where('slug', $request->category);
        });
    }

    $events = $query->get();

    return view('welcome', compact('events', 'categories', 'partners'));
}
}
