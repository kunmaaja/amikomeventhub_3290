<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $transaction = session('transaction');

        // Jika user langsung akses /my-ticket tanpa checkout, kembalikan ke home
        if (!$transaction) {
            return redirect()->route('home')->with('error', 'Belum ada transaksi.');
        }

        // Memanggil file 'ticket.blade.php' sambil mengirimkan variabel $transaction
        return view('ticket', compact('transaction'));
    }
}