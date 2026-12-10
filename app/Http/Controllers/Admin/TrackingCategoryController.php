<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TrackingCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TrackingCategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.tracking-categories.index', [
            'categories' => TrackingCategory::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80', Rule::unique('tracking_categories', 'name')],
        ]);

        TrackingCategory::create([
            'name' => trim($validated['name']),
        ]);

        return back()->with('success', 'Shipment Category berhasil ditambahkan.');
    }

    public function update(Request $request, TrackingCategory $trackingCategory): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80', Rule::unique('tracking_categories', 'name')->ignore($trackingCategory->id)],
        ]);

        $trackingCategory->update([
            'name' => trim($validated['name']),
        ]);

        return back()->with('success', 'Shipment Category berhasil diperbarui.');
    }

    public function destroy(TrackingCategory $trackingCategory): RedirectResponse
    {
        $trackingCategory->delete();

        return back()->with('success', 'Shipment Category berhasil dihapus.');
    }
}
