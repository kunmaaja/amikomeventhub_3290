<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    function index(){
    
    }

    public function show($id)
    {
        // 3. Ambil data event dari database berdasarkan ID-nya.
        // Jika ID tidak ditemukan (misal nyasar), otomatis memunculkan halaman 404.
        $event = Event::findOrFail($id);

        // 4. Lempar variabel $event ke file blade 'event-detail'
        return view('event-detail', compact('event'));
    }

    public function checkout($id)
    {
        $event = Event::findOrFail($id);
        return view('checkout', compact('event'));
    }

    public function ticket($id)
    {
        $event = Event::findOrFail($id);
        return view('ticket', compact('event'));
    }
}
