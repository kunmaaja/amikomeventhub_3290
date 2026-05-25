<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    public function index(Request $request)
{
    $query = Partner::query();

    if ($request->filled('search')) {
        $query->where('name', 'LIKE', '%' . $request->search . '%');
    }

    $partners = $query->latest()->paginate(10)->withQueryString();

    return view('admin.partners.index', compact('partners'));
}

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'logo_url' => 'required|string',
        ]);

        Partner::create($request->only('name', 'logo_url'));

        return redirect()->route('admin.partners.index')
                         ->with('success', 'Partner berhasil ditambahkan!');
    }

    public function edit(Partner $partner)
{
    return view('admin.partners.edit', compact('partner'));
}

public function update(Request $request, Partner $partner)
{
    $request->validate([
        'name'     => 'required|string|max:255',
        'logo_url' => 'required|string',
    ]);

    $partner->update($request->only('name', 'logo_url'));

    return redirect()->route('admin.partners.index')
                     ->with('success', 'Partner berhasil diperbarui!');
}

public function destroy(Partner $partner)
{
    $partner->delete();
    return redirect()->route('admin.partners.index')
                     ->with('success', 'Partner berhasil dihapus!');
}
}