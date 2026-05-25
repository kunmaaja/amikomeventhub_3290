@extends('layouts.admin')

@section('title', 'Laporan Transaksi')

@section('content')
<div class="p-6 lg:p-8 space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-slate-800">Laporan Transaksi</h1>
        <p class="text-sm text-slate-500 mt-1">Pantau arus kas dan penjualan tiket Anda.</p>
    </div>

    {{-- Stat Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Total Transaksi</p>
            <p class="text-3xl font-bold text-slate-800 mt-1">{{ number_format($stats['total']) }}</p>
            <p class="text-xs text-slate-400 mt-1">dari checkout user</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Berhasil</p>
            <p class="text-3xl font-bold text-green-600 mt-1">{{ number_format($stats['success']) }}</p>
            <p class="text-xs text-slate-400 mt-1">
                {{ $stats['total'] ? round($stats['success'] / $stats['total'] * 100) : 0 }}% dari total
            </p>
        </div>
        <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Pending</p>
            <p class="text-3xl font-bold text-orange-500 mt-1">{{ number_format($stats['pending']) }}</p>
            <p class="text-xs text-slate-400 mt-1">menunggu pembayaran</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Total Pendapatan</p>
            <p class="text-xl font-bold text-slate-800 mt-1">Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</p>
            <p class="text-xs text-slate-400 mt-1">transaksi success</p>
        </div>
    </div>

    {{-- Filter & Tabel --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">

        {{-- Toolbar filter --}}
        <form method="GET" action="{{ route('admin.transactions.index') }}"
              class="flex flex-wrap gap-3 p-4 border-b border-slate-100">

            <div class="relative flex-1 min-w-[200px]">
                <span class="absolute inset-y-0 left-3 flex items-center text-slate-400 pointer-events-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                    </svg>
                </span>
                <input type="text" name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari order ID, nama, atau email..."
                       class="w-full pl-9 pr-4 py-2 text-sm border border-slate-200 rounded-lg
                              bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-300">
            </div>

            <select name="status"
                    class="text-sm border border-slate-200 rounded-lg bg-slate-50 px-3 py-2
                           focus:outline-none focus:ring-2 focus:ring-indigo-300">
                <option value="">Semua Status</option>
                <option value="success" @selected(request('status') === 'success')>Success</option>
                <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                <option value="failed"  @selected(request('status') === 'failed')>Gagal</option>
                <option value="free"    @selected(request('status') === 'free')>Free</option>
                <option value="refund"  @selected(request('status') === 'refund')>Refund</option>
            </select>

            <select name="event_id"
                    class="text-sm border border-slate-200 rounded-lg bg-slate-50 px-3 py-2
                           focus:outline-none focus:ring-2 focus:ring-indigo-300">
                <option value="">Semua Event</option>
                @foreach($events as $event)
                    <option value="{{ $event->id }}" @selected(request('event_id') == $event->id)>
                        {{ $event->name }}
                    </option>
                @endforeach
            </select>

            <select name="period"
                    class="text-sm border border-slate-200 rounded-lg bg-slate-50 px-3 py-2
                           focus:outline-none focus:ring-2 focus:ring-indigo-300">
                <option value="">Semua Waktu</option>
                <option value="today" @selected(request('period') === 'today')>Hari Ini</option>
                <option value="week"  @selected(request('period') === 'week')>7 Hari Terakhir</option>
                <option value="month" @selected(request('period') === 'month')>Bulan Ini</option>
            </select>

            <button type="submit"
                    class="px-4 py-2 text-sm bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                Filter
            </button>

            @if(request()->hasAny(['search','status','event_id','period']))
                <a href="{{ route('admin.transactions.index') }}"
                   class="px-4 py-2 text-sm border border-slate-200 rounded-lg
                          text-slate-600 hover:bg-slate-50 transition">
                    Reset
                </a>
            @endif
        </form>

        {{-- Tabel --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-400 text-xs font-semibold uppercase tracking-wide">
                        <th class="px-6 py-3">Order ID</th>
                        <th class="px-6 py-3">Detail Pembeli</th>
                        <th class="px-6 py-3">Event</th>
                        <th class="px-6 py-3">Tgl Transaksi</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Total Tagihan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($transactions as $trx)
                        @php $badge = $trx->status_badge; @endphp
                        <tr class="hover:bg-slate-50/50 transition text-slate-700">

                            <td class="px-6 py-4">
                                <span class="font-mono font-bold bg-indigo-50 text-indigo-600
                                             px-3 py-1 rounded-lg text-sm">
                                    #{{ $trx->order_id }}
                                </span>
                            </td>

                            {{-- Pakai customer_name & customer_email dari form checkout --}}
                            <td class="px-6 py-4">
                                <p class="font-bold text-slate-800">{{ $trx->customer_name }}</p>
                                <p class="text-xs text-slate-400">{{ $trx->customer_email }}</p>
                            </td>

                            <td class="px-6 py-4">
                                <p class="font-medium text-slate-700">{{ $trx->event->name }}</p>
                                <p class="text-xs text-slate-400">{{ $trx->quantity }} tiket</p>
                            </td>

                            <td class="px-6 py-4 text-sm text-slate-500">
                                {{ $trx->created_at->format('d M Y, H:i') }}
                            </td>

                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-lg text-xs font-bold uppercase
                                             ring-1 {{ $badge['class'] }}">
                                    {{ $badge['label'] }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-right font-black
                                @if($trx->status === 'pending') text-orange-600
                                @elseif($trx->status === 'failed') text-slate-400 line-through
                                @elseif($trx->status === 'refund') text-pink-600
                                @elseif($trx->status === 'free')   text-slate-400
                                @else text-slate-900 @endif">
                                {{ $trx->formatted_amount }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400 text-sm">
                                Belum ada transaksi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Paginasi --}}
        <div class="flex flex-col sm:flex-row items-center justify-between gap-3 px-6 py-4
                    border-t border-slate-100">
            <p class="text-xs text-slate-400">
                Menampilkan {{ $transactions->firstItem() ?? 0 }}–{{ $transactions->lastItem() ?? 0 }}
                dari {{ $transactions->total() }} transaksi
            </p>
            {{ $transactions->links() }}
        </div>
    </div>

</div>
@endsection