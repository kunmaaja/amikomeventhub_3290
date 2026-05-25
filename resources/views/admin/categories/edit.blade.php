@extends('layouts.admin')
@section('page_title', 'Edit Kategori')
@section('content')

<div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm max-w-lg">
    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-bold mb-1">Nama Kategori</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}"
                   class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-100 rounded-2xl outline-none focus:border-indigo-600 transition" required>
            @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t">
            <a href="{{ route('admin.categories.index') }}" class="px-5 py-3 text-slate-500 font-bold">Batal</a>
            <button type="submit" class="px-8 py-3 bg-indigo-600 text-white rounded-2xl font-bold hover:bg-indigo-700">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

@endsection