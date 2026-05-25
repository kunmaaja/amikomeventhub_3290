@extends('layouts.app')

@section('content')

   <section class="max-w-7xl mx-auto px-6 py-20 flex flex-col md:flex-row items-center gap-12">
        <div class="flex-1 space-y-8">
            <span
                class="inline-block px-4 py-1.5 bg-indigo-100 text-indigo-700 rounded-full text-sm font-bold uppercase tracking-wider">#1
                Event Platform</span>
            <h1 class="text-5xl md:text-7xl font-extrabold leading-tight">
                Temukan & Pesan <span class="text-indigo-600">Tiket Event</span> Impianmu.
            </h1>
            <p class="text-lg text-slate-500 max-w-lg leading-relaxed">
                Dari konser musik hingga workshop teknologi, semua ada di genggamanmu. Pesan aman & cepat dengan
                Midtrans.
            </p>
            <div class="flex gap-4">
                <a href="#events"
                    class="px-8 py-4 bg-indigo-600 text-white rounded-2xl font-bold text-lg shadow-xl shadow-indigo-200 hover:scale-105 transition-transform">
                    Mulai Jelajah
                </a>
                <a href="#"
                    class="px-8 py-4 border-2 border-slate-200 rounded-2xl font-bold text-lg hover:border-indigo-600 hover:text-indigo-600 transition">
                    Cara Pesan
                </a>
            </div>
        </div>
        <div class="flex-1 relative">
            <div
                class="absolute -top-10 -left-10 w-64 h-64 bg-indigo-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob">
            </div>
            <div
                class="absolute -bottom-10 -right-10 w-64 h-64 bg-purple-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000">
            </div>
            <img src="assets/concert.png" alt="Concert"
                class="rounded-[2rem] shadow-2xl relative z-10 w-full object-cover aspect-[4/5] object-center">

            <div class="absolute -bottom-6 -left-6 glass p-6 rounded-2xl shadow-xl z-20 border border-white">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center text-green-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 font-bold uppercase">Terverifikasi</p>
                        <p class="font-bold">Pembayaran Aman via Midtrans</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="events" class="max-w-7xl mx-auto px-6 py-20">
        <div class="flex justify-between items-end mb-12">
            <div>
                <h2 class="text-3xl font-extrabold mb-2">Event Terdekat</h2>
                <p class="text-slate-500 font-medium">Jangan sampai ketinggalan acara seru minggu ini!</p>
            </div>
            <div class="flex gap-2">
                <button class="p-3 border rounded-xl hover:bg-white hover:shadow-md transition">Semua Kategori</button>
            </div>
        </div>

        {{-- Tab Filter Kategori --}}
        <div class="flex gap-3 justify-center mb-8 flex-wrap">
            <a href="/" class="px-4 py-2 bg-slate-200 rounded-full font-bold hover:bg-slate-300 transition">
                Semua
            </a>
            @foreach($categories as $cat)
                <a href="/?category={{ $cat->slug }}"
                   class="px-4 py-2 {{ request('category') == $cat->slug ? 'bg-indigo-600 text-white' : 'bg-indigo-100 text-indigo-700' }} rounded-full font-bold hover:bg-indigo-600 hover:text-white transition">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>

        {{-- Grid Event --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($events as $event)
            <div class="bg-white rounded-3xl border shadow-sm overflow-hidden hover:shadow-xl transition">
                <img src="https://placehold.co/400x250" class="w-full h-48 object-cover">
                <div class="p-6">
                    <span class="text-xs font-bold text-indigo-600 uppercase">{{ $event->category->name }}</span>
                    <h3 class="text-xl font-black mt-1 mb-2">{{ $event->title }}</h3>
                    <p class="text-sm text-slate-500 mb-4">📅 {{ $event->date->format('d M Y, H:i') }}</p>
                    <div class="flex justify-between items-center">
                        <span class="text-2xl font-black text-indigo-600">
                            Rp {{ number_format($event->price, 0, ',', '.') }}
                        </span>
                        <a href="{{ route('events.show', $event->id) }}"
   class="px-5 py-2 bg-indigo-50 text-indigo-600 rounded-xl font-bold
          hover:bg-indigo-600 hover:text-white transition">
    Lihat Detail
</a>
                            
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center py-12 text-slate-400">
                Belum ada event untuk kategori ini.
            </div>
            @endforelse
        </div>
    </section>

    {{-- ===== SECTION KATEGORI ===== --}}
    <section class="py-12 bg-slate-50">
        <div class="max-w-6xl mx-auto px-6">
            <h2 class="text-2xl font-black text-center mb-8">Kategori Acara</h2>
            <div class="flex flex-wrap gap-3 justify-center">
                @foreach($categories as $cat)
                    <a href="/?category={{ $cat->slug }}"
                       class="px-5 py-2 bg-white border-2 border-indigo-100 text-indigo-700 rounded-full font-bold hover:bg-indigo-600 hover:text-white hover:border-indigo-600 transition shadow-sm">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===== SECTION PARTNER ===== --}}
    <section class="py-16 bg-white">
        <div class="max-w-6xl mx-auto px-6">
            <h2 class="text-2xl font-black text-center mb-2">Partner Kami</h2>
            <p class="text-center text-slate-500 mb-10">Platform ini didukung oleh mitra-mitra terpercaya berikut</p>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
                @forelse($partners as $partner)
                <div class="flex flex-col items-center gap-3 p-4 bg-slate-50 rounded-2xl border border-slate-100 hover:shadow-md transition">
                    <img src="{{ $partner->logo_url }}"
                         alt="{{ $partner->name }}"
                         class="w-20 h-20 rounded-xl object-contain">
                    <p class="text-sm font-bold text-slate-700 text-center">{{ $partner->name }}</p>
                </div>
                @empty
                <p class="col-span-5 text-center text-slate-400">Belum ada partner.</p>
                @endforelse
            </div>
        </div>
    </section>

@endsection