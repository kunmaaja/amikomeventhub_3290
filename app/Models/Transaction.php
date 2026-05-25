<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'order_id',
        'user_id',
        'event_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'quantity',
        'amount',
        'status',
    ];

    // ── Relasi ──

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    // ── Accessor: format Rupiah ──

    public function getFormattedAmountAttribute(): string
    {
        return $this->amount === 0
            ? 'Rp 0'
            : 'Rp ' . number_format($this->amount, 0, ',', '.');
    }

    // ── Accessor: badge status ──

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'success' => ['label' => 'SUCCESS', 'class' => 'bg-green-100 text-green-700 ring-green-200'],
            'pending' => ['label' => 'PENDING', 'class' => 'bg-orange-100 text-orange-700 ring-orange-200'],
            'failed'  => ['label' => 'GAGAL',   'class' => 'bg-red-100 text-red-700 ring-red-200'],
            'refund'  => ['label' => 'REFUND',  'class' => 'bg-pink-100 text-pink-700 ring-pink-200'],
            'free'    => ['label' => 'FREE',    'class' => 'bg-slate-100 text-slate-600 ring-slate-200'],
            default   => ['label' => strtoupper($this->status), 'class' => 'bg-slate-100 text-slate-600'],
        };
    }
}