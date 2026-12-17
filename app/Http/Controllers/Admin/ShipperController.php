<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shipper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ShipperController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $shippers = Shipper::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($q) use ($search): void {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.shippers.index', [
            'shippers' => $shippers,
            'search' => $search,
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $query = trim((string) $request->query('q', ''));

        $shippers = Shipper::query()
            ->when($query !== '', function ($builder) use ($query): void {
                $builder->where(function ($q) use ($query): void {
                    $q->where('name', 'like', "%{$query}%")
                        ->orWhere('contact_name', 'like', "%{$query}%")
                        ->orWhere('phone', 'like', "%{$query}%")
                        ->orWhere('email', 'like', "%{$query}%");
                });
            })
            ->orderBy('name')
            ->limit(15)
            ->get(['id', 'code', 'name', 'contact_name', 'phone', 'email', 'address']);

        return response()->json($shippers);
    }

    public function create(): View
    {
        return view('admin.shippers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['nullable', 'string', 'max:10'],
            'name' => ['required', 'string', 'max:255'],
            'contact_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:40', Rule::unique('shippers', 'phone')],
            'email' => ['nullable', 'email', 'max:150'],
            'address' => ['required', 'string'],
        ]);

        Shipper::create($validated);

        return redirect()
            ->route('admin.shippers.index')
            ->with('success', 'Data shipper berhasil ditambahkan.');
    }

    public function edit(Shipper $shipper): View
    {
        return view('admin.shippers.edit', [
            'shipper' => $shipper,
        ]);
    }

    public function update(Request $request, Shipper $shipper): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['nullable', 'string', 'max:10'],
            'name' => ['required', 'string', 'max:255'],
            'contact_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:40', Rule::unique('shippers', 'phone')->ignore($shipper->id)],
            'email' => ['nullable', 'email', 'max:150'],
            'address' => ['required', 'string'],
        ]);

        $shipper->update($validated);

        return redirect()
            ->route('admin.shippers.index')
            ->with('success', 'Data shipper berhasil diperbarui.');
    }

    public function destroy(Shipper $shipper): RedirectResponse
    {
        $shipper->delete();

        return redirect()
            ->route('admin.shippers.index')
            ->with('success', 'Data shipper berhasil dihapus.');
    }
}
