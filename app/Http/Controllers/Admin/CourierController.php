<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Courier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CourierController extends Controller
{
    public function index(): View
    {
        return view('admin.couriers.index', [
            'couriers' => Courier::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80', Rule::unique('couriers', 'name')],
        ]);

        Courier::create(['name' => trim($validated['name'])]);

        return back()->with('success', 'Courier berhasil ditambahkan.');
    }

    public function update(Request $request, Courier $courier): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80', Rule::unique('couriers', 'name')->ignore($courier->id)],
        ]);

        $courier->update(['name' => trim($validated['name'])]);

        return back()->with('success', 'Courier berhasil diperbarui.');
    }

    public function destroy(Courier $courier): RedirectResponse
    {
        $courier->delete();

        return back()->with('success', 'Courier berhasil dihapus.');
    }
}
