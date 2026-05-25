<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Event;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with('event')->latest();

        // Pencarian: order ID, nama, atau email pembeli
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('order_id',        'like', "%{$s}%")
                  ->orWhere('customer_name',  'like', "%{$s}%")
                  ->orWhere('customer_email', 'like', "%{$s}%");
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter event
        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        // Filter periode
        if ($request->filled('period')) {
            match ($request->period) {
                'today' => $query->whereDate('created_at', today()),
                'week'  => $query->where('created_at', '>=', now()->subDays(7)),
                'month' => $query->whereMonth('created_at', now()->month)
                                 ->whereYear('created_at', now()->year),
                default => null,
            };
        }

        $transactions = $query->paginate(10)->withQueryString();

        // Statistik (mengikuti filter aktif)
        $baseQuery = Transaction::query()
            ->when($request->filled('search'), function ($q) use ($request) {
                $s = $request->search;
                $q->where(fn($q2) =>
                    $q2->where('order_id',        'like', "%{$s}%")
                       ->orWhere('customer_name',  'like', "%{$s}%")
                       ->orWhere('customer_email', 'like', "%{$s}%")
                );
            })
            ->when($request->filled('status'),   fn($q) => $q->where('status', $request->status))
            ->when($request->filled('event_id'), fn($q) => $q->where('event_id', $request->event_id))
            ->when($request->filled('period'), function ($q) use ($request) {
                match ($request->period) {
                    'today' => $q->whereDate('created_at', today()),
                    'week'  => $q->where('created_at', '>=', now()->subDays(7)),
                    'month' => $q->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year),
                    default => null,
                };
            });

        $stats = [
            'total'   => (clone $baseQuery)->count(),
            'success' => (clone $baseQuery)->where('status', 'success')->count(),
            'pending' => (clone $baseQuery)->where('status', 'pending')->count(),
            'revenue' => (clone $baseQuery)->where('status', 'success')->sum('amount'),
        ];

        $events = Event::orderBy('title')->get(['id', 'title']);

        return view('admin.transactions', compact('transactions', 'stats', 'events'));
    }
}