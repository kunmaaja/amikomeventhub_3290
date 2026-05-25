@extends('layouts.admin')
@section('page_title', 'Edit Partner')
@section('content')

<div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm max-w-lg">
    <form action="{{ route('admin.partners.update', $partner->id) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-bold mb-1">Nama Partner</label>
            <input type="text" name="name" value="{{ old('name', $partner->name) }}"
                   class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-100 rounded-2xl outline-none focus:border-indigo-600 transition" required>
        </div>

        <div>
            <label class="block text-sm font-bold mb-1">URL Logo</label>
            <input type="text" name="logo_url" value="{{ old('logo_url', $partner->logo_url) }}"
                   class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-100 rounded-2xl outline-none focus:border-indigo-600 transition" required>
            <div class="mt-2">
                <p class="text-xs text-slate-400 mb-1">Preview logo saat ini:</p>
                <img src="{{ $partner->logo_url }}" class="w-16 h-16 rounded-xl object-cover shadow">
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t">
            <a href="{{ route('admin.partners.index') }}" class="px-5 py-3 text-slate-500 font-bold">Batal</a>
            <button type="submit" class="px-8 py-3 bg-indigo-600 text-white rounded-2xl font-bold hover:bg-indigo-700">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

@endsection