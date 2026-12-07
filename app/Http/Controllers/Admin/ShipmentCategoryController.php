<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShipmentCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ShipmentCategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.shipment-categories.index', [
            'categories' => ShipmentCategory::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50', Rule::unique('shipment_categories', 'name')],
        ]);

        ShipmentCategory::create([
            'name' => strtoupper(trim($validated['name'])),
            'slug' => Str::slug($validated['name']),
        ]);

        return back()->with('success', 'Kategori shipment berhasil ditambahkan.');
    }

    public function update(Request $request, ShipmentCategory $shipmentCategory): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50', Rule::unique('shipment_categories', 'name')->ignore($shipmentCategory->id)],
        ]);

        $shipmentCategory->update([
            'name' => strtoupper(trim($validated['name'])),
            'slug' => Str::slug($validated['name']),
        ]);

        return back()->with('success', 'Kategori shipment berhasil diperbarui.');
    }

    public function destroy(ShipmentCategory $shipmentCategory): RedirectResponse
    {
        $shipmentCategory->delete();

        return back()->with('success', 'Kategori shipment berhasil dihapus.');
    }
}
