@extends('layouts.admin')
@section('page_title', 'Kelola Kategori')
@section('content')

{{-- Form Tambah Kategori --}}
<div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm max-w-lg mb-8">
    <h2 class="text-lg font-bold mb-4">Tambah Kategori Baru</h2>
    <form action="{{ route('admin.categories.store') }}" method="POST" class="flex gap-3">
        @csrf
        <input type="text" name="name" placeholder="Nama kategori..." value="{{ old('name') }}"
               class="flex-1 px-4 py-3 bg-slate-50 border-2 border-slate-100 rounded-2xl outline-none focus:border-indigo-600 transition" required>
        <button type="submit" class="px-6 py-3 bg-indigo-600 text-white rounded-2xl font-bold hover:bg-indigo-700 transition">
            Tambah
        </button>
    </form>
    @error('name') <p class="text-red-500 text-sm mt-2">{{ $message }}</p> @enderror
</div>

{{-- Form Search --}}
<form action="{{ route('admin.categories.index') }}" method="GET" class="mb-6">
    <div class="flex gap-3 max-w-md">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Cari nama kategori..."
               class="flex-1 px-4 py-3 bg-white border-2 border-slate-200 rounded-2xl outline-none focus:border-indigo-600 transition">
        <button type="submit"
                class="px-5 py-3 bg-indigo-600 text-white rounded-2xl font-bold hover:bg-indigo-700 transition">
            Cari
        </button>
        @if(request('search'))
            <a href="{{ route('admin.categories.index') }}"
               class="px-5 py-3 bg-slate-100 text-slate-600 rounded-2xl font-bold hover:bg-slate-200 transition flex items-center justify-center">
                Reset
            </a>
        @endif
    </div>
</form>

{{-- Tabel Daftar Kategori --}}
<div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-slate-50 text-slate-400 text-xs uppercase tracking-widest">
            <tr>
                <th class="px-6 py-4">No</th>
                <th class="px-6 py-4">Nama Kategori</th>
                <th class="px-6 py-4">Slug</th>
                <th class="px-6 py-4">Dibuat</th>
                <th class="px-6 py-4">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($categories as $i => $cat)
            <tr class="hover:bg-slate-50 transition">
                <td class="px-6 py-4 text-slate-400">{{ $categories->firstItem() + $i }}</td>
                <td class="px-6 py-4 font-bold">{{ $cat->name }}</td>
                <td class="px-6 py-4 text-slate-400 font-mono text-sm">{{ $cat->slug }}</td>
                <td class="px-6 py-4 text-slate-400 text-sm">{{ $cat->created_at->format('d/m/Y') }}</td>
                <td class="px-6 py-4 flex gap-2">
                    <a href="{{ route('admin.categories.edit', $cat->id) }}"
                       class="p-2 bg-indigo-50 text-indigo-600 rounded-xl hover:bg-indigo-600 hover:text-white transition">✏️</a>
                    <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST"
                          onsubmit="return confirm('Yakin hapus kategori ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="p-2 bg-rose-50 text-rose-600 rounded-xl hover:bg-rose-600 hover:text-white transition">🗑️</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-10 text-center text-slate-400">Belum ada kategori.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    {{-- Pagination dengan Menjaga Query String Search --}}
    <div class="px-6 py-4 border-t">
        {{ $categories->withQueryString()->links() }}
    </div>
</div>

@endsection