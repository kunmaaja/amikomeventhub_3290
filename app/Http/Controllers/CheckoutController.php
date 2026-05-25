<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    /**
     * Menampilkan halaman checkout berdasarkan Event yang dipilih.
     * (sama seperti sebelumnya)
     */
    public function index(Request $request, $id)
    {
        $event    = Event::findOrFail($id);
        $quantity = $request->query('quantity', 1);

        return view('checkout', compact('event', 'quantity'));
    }

    /**
     * Menangani submit form setelah klik 'Bayar Sekarang'.
     * DITAMBAH: menyimpan transaksi ke tabel transactions.
     */
    public function store(Request $request, $id)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email',
            'phone'    => 'required|string',
            'quantity' => 'required|integer|min:1',
        ]);

        // Ambil data event dari DB
        $event    = Event::findOrFail($id);
        $quantity = (int) $request->quantity;

        // Hitung total harga
        // Sesuaikan field harga dengan model Event kamu (price / harga / ticket_price)
        $price  = $event->price ?? 0;
        $amount = $price * $quantity;

        // Generate order_id unik
        $orderId = 'TRX-' . rand(10000, 99999);

        // ── BARU: Simpan transaksi ke database ──────────────────────────────
        Transaction::create([
            'order_id'       => $orderId,
            'user_id'        => Auth::check() ? Auth::id() : null,
            'event_id'       => $event->id,
            'customer_name'  => $request->name,
            'customer_email' => $request->email,
            'customer_phone' => $request->phone,
            'quantity'       => $quantity,
            'amount'         => $amount,
            // Gratis langsung success, berbayar mulai pending
            'status'         => $amount === 0 ? 'success' : 'pending',
        ]);
        // ────────────────────────────────────────────────────────────────────

        // Data invoice untuk halaman tiket (sama seperti sebelumnya)
        $transactionData = [
            'customer_name'  => $request->name,
            'event_name'     => $event->name,
            'event_date'     => $event->date,
            'event_location' => $event->location,
            'order_id'       => $orderId,
            'ticket_code'    => 'TKT-' . rand(10000000, 99999999),
        ];

        // Simpan ke session agar terbaca di halaman /my-ticket
        return redirect()->route('my-ticket')->with('transaction', $transactionData);
    }
}