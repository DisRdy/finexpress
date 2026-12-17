<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Receiver;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReceiverController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $receivers = Receiver::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($q) use ($search): void {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.receivers.index', [
            'receivers' => $receivers,
            'search' => $search,
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $query = trim((string) $request->query('q', ''));

        $receivers = Receiver::query()
            ->when($query !== '', function ($builder) use ($query): void {
                $builder->where(function ($q) use ($query): void {
                    $q->where('name', 'like', "%{$query}%")
                        ->orWhere('contact_person', 'like', "%{$query}%")
                        ->orWhere('phone', 'like', "%{$query}%")
                        ->orWhere('email', 'like', "%{$query}%");
                });
            })
            ->orderBy('name')
            ->limit(15)
            ->get(['id', 'name', 'contact_person', 'phone', 'email', 'address']);

        return response()->json($receivers);
    }

    public function create(): View
    {
        return view('admin.receivers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:40', Rule::unique('receivers', 'phone')],
            'email' => ['nullable', 'email', 'max:150'],
            'address' => ['required', 'string'],
        ]);

        Receiver::create($validated);

        return redirect()
            ->route('admin.receivers.index')
            ->with('success', 'Data receiver berhasil ditambahkan.');
    }

    public function edit(Receiver $receiver): View
    {
        return view('admin.receivers.edit', [
            'receiver' => $receiver,
        ]);
    }

    public function update(Request $request, Receiver $receiver): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:40', Rule::unique('receivers', 'phone')->ignore($receiver->id)],
            'email' => ['nullable', 'email', 'max:150'],
            'address' => ['required', 'string'],
        ]);

        $receiver->update($validated);

        return redirect()
            ->route('admin.receivers.index')
            ->with('success', 'Data receiver berhasil diperbarui.');
    }

    public function destroy(Receiver $receiver): RedirectResponse
    {
        $receiver->delete();

        return redirect()
            ->route('admin.receivers.index')
            ->with('success', 'Data receiver berhasil dihapus.');
    }
}
