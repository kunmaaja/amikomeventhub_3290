@extends('layouts.app')

@section('content')

<div class="max-w-4xl mx-auto px-6 py-12">

    {{-- Tombol Kembali --}}
    <a href="{{ route('home') }}"
       class="inline-flex items-center gap-2 text-indigo-600 font-bold hover:text-indigo-800 transition mb-8">
        ← Kembali ke Daftar Event
    </a>

    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">

        {{-- Gambar / Poster Event --}}
        <div class="w-full h-72 bg-indigo-50 flex items-center justify-center overflow-hidden">
            @if($event->poster_path)
                <img src="{{ asset('storage/' . $event->poster_path) }}"
                     alt="{{ $event->title }}"
                     class="w-full h-full object-cover">
            @else
                <img src="https://placehold.co/800x300?text={{ urlencode($event->title) }}"
                     alt="{{ $event->title }}"
                     class="w-full h-full object-cover">
            @endif
        </div>

        {{-- Konten Detail --}}
        <div class="p-8 md:p-12">

            {{-- Badge Kategori --}}
            <span class="inline-block px-3 py-1 bg-indigo-100 text-indigo-700 text-xs font-black uppercase rounded-full mb-4">
                {{ $event->category->name ?? 'Umum' }}
            </span>

            {{-- Judul --}}
            <h1 class="text-3xl md:text-4xl font-black text-slate-900 mb-6">
                {{ $event->title }}
            </h1>

            {{-- Info Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">

                <div class="flex items-start gap-3 p-4 bg-slate-50 rounded-2xl">
                    <span class="text-2xl">📅</span>
                    <div>
                        <p class="text-xs text-slate-400 font-bold uppercase tracking-wide">Tanggal & Waktu</p>
                        <p class="font-bold text-slate-800">
                            {{ $event->date->format('d M Y') }}
                        </p>
                        <p class="text-sm text-slate-500">
                            {{ $event->date->format('H:i') }} WIB
                        </p>
                    </div>
                </div>

                <div class="flex items-start gap-3 p-4 bg-slate-50 rounded-2xl">
                    <span class="text-2xl">📍</span>
                    <div>
                        <p class="text-xs text-slate-400 font-bold uppercase tracking-wide">Lokasi</p>
                        <p class="font-bold text-slate-800">{{ $event->location }}</p>
                    </div>
                </div>

                <div class="flex items-start gap-3 p-4 bg-indigo-50 rounded-2xl">
                    <span class="text-2xl">🎟️</span>
                    <div>
                        <p class="text-xs text-indigo-400 font-bold uppercase tracking-wide">Harga Tiket</p>
                        <p class="font-black text-indigo-700 text-xl">
                            @if($event->price == 0)
                                GRATIS
                            @else
                                Rp {{ number_format($event->price, 0, ',', '.') }}
                            @endif
                        </p>
                        <p class="text-xs text-slate-400">Sisa {{ $event->stock }} tiket</p>
                    </div>
                </div>

            </div>

            {{-- Deskripsi --}}
            <div class="mb-10">
                <h2 class="text-lg font-black text-slate-800 mb-3">Tentang Acara Ini</h2>
                <p class="text-slate-600 leading-relaxed">
                    {{ $event->description ?? 'Tidak ada deskripsi tersedia.' }}
                </p>
            </div>

            {{-- Tombol Beli Tiket --}}
            <div class="pt-6 border-t border-slate-100">
                @if($event->stock > 0)
                    <a href="{{ route('checkout', $event->id) }}"
                       class="inline-block px-10 py-4 bg-indigo-600 text-white font-black text-lg rounded-2xl
                              shadow-lg shadow-indigo-200 hover:bg-indigo-700 hover:shadow-indigo-300
                              active:scale-95 transition-all duration-200">
                        Beli Tiket Sekarang →
                    </a>
                @else
                    <button disabled
                            class="inline-block px-10 py-4 bg-slate-200 text-slate-400 font-black text-lg rounded-2xl cursor-not-allowed">
                        Tiket Habis
                    </button>
                @endif
            </div>

        </div>
    </div>

</div>

@endsection