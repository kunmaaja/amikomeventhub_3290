@extends('layouts.admin')
@section('page_title', 'Kelola Partner')
@section('content')

{{-- Form Tambah Partner --}}
<div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm max-w-xl mb-8">
    <h2 class="text-lg font-bold mb-4">Tambah Partner Baru</h2>
    <form action="{{ route('admin.partners.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-bold mb-1">Nama Partner</label>
            <input type="text" name="name" value="{{ old('name') }}"
                   class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-100 rounded-2xl outline-none focus:border-indigo-600 transition" required>
            @error('name') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-sm font-bold mb-1">URL Logo</label>
            <input type="text" name="logo_url" value="{{ old('logo_url', 'https://placehold.co/200x200') }}"
                   class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-100 rounded-2xl outline-none focus:border-indigo-600 transition" required>
            @error('logo_url') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="px-6 py-3 bg-indigo-600 text-white rounded-2xl font-bold hover:bg-indigo-700 transition">
            Simpan Partner
        </button>
    </form>
</div>

{{-- Form Search --}}
<form action="{{ route('admin.partners.index') }}" method="GET" class="mb-6">
    <div class="flex gap-3 max-w-md">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Cari nama partner..."
               class="flex-1 px-4 py-3 bg-white border-2 border-slate-200 rounded-2xl outline-none focus:border-indigo-600 transition">
        <button type="submit"
                class="px-5 py-3 bg-indigo-600 text-white rounded-2xl font-bold hover:bg-indigo-700 transition">
            Cari
        </button>
        @if(request('search'))
            <a href="{{ route('admin.partners.index') }}"
               class="px-5 py-3 bg-slate-100 text-slate-600 rounded-2xl font-bold hover:bg-slate-200 transition flex items-center justify-center">
                Reset
            </a>
        @endif
    </div>
</form>

{{-- Tabel Daftar Partner --}}
<div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-slate-50 text-slate-400 text-xs uppercase tracking-widest">
            <tr>
                <th class="px-6 py-4">No</th>
                <th class="px-6 py-4">Logo</th>
                <th class="px-6 py-4">Nama Partner</th>
                <th class="px-6 py-4">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($partners as $i => $partner)
            <tr class="hover:bg-slate-50 transition">
                <td class="px-6 py-4 text-slate-400">{{ $partners->firstItem() + $i }}</td>
                <td class="px-6 py-4">
                    <img src="{{ $partner->logo_url }}" class="w-14 h-14 rounded-xl object-cover shadow">
                </td>
                <td class="px-6 py-4 font-bold">{{ $partner->name }}</td>
                <td class="px-6 py-4 flex gap-2">
                    <a href="{{ route('admin.partners.edit', $partner->id) }}"
                       class="p-2 bg-indigo-50 text-indigo-600 rounded-xl hover:bg-indigo-600 hover:text-white transition">✏️</a>
                    <form action="{{ route('admin.partners.destroy', $partner->id) }}" method="POST"
                          onsubmit="return confirm('Yakin hapus partner ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="p-2 bg-rose-50 text-rose-600 rounded-xl hover:bg-rose-600 hover:text-white transition">🗑️</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-6 py-10 text-center text-slate-400">Belum ada data partner.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    {{-- Pagination dengan Menjaga Query String Search --}}
    <div class="px-6 py-4 border-t">
        {{ $partners->withQueryString()->links() }}
    </div>
</div>

@endsection