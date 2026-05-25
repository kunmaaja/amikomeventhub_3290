<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Ticket;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $users   = User::all();
        $tickets = Ticket::with('event')->get();

        if ($users->isEmpty() || $tickets->isEmpty()) {
            $this->command->warn('Pastikan UserSeeder dan EventSeeder sudah dijalankan terlebih dahulu.');
            return;
        }

        $statuses = ['success', 'success', 'success', 'pending', 'failed', 'free', 'refund'];

        foreach (range(1, 30) as $i) {
            $ticket = $tickets->random();
            $status = $ticket->price === 0 ? 'free' : $statuses[array_rand($statuses)];

            Transaction::create([
                'order_id'       => Transaction::generateOrderId(),
                'user_id'        => $users->random()->id,
                'event_id'       => $ticket->event_id,
                'ticket_id'      => $ticket->id,
                'quantity'       => 1,
                'amount'         => $ticket->price,
                'status'         => $status,
                'payment_method' => $status === 'free' ? null : 'transfer',
                'paid_at'        => $status === 'success' ? now()->subDays(rand(1, 30)) : null,
                'created_at'     => now()->subDays(rand(0, 60)),
            ]);
        }

        $this->command->info('30 data transaksi dummy berhasil dibuat.');
    }
}