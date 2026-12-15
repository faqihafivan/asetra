<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\StoreLocationRequest;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Location::withCount('assetUnits');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('pic_name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('room_type')) {
            $query->where('room_type', $request->room_type);
        }

        $locations = $query->orderBy('name')->paginate(12)->withQueryString();

        return view('master.locations.index', compact('locations'));
    }

    public function create(): View
    {
        return view('master.locations.create');
    }

    public function store(StoreLocationRequest $request): RedirectResponse
    {
        Location::create($request->validated());

        return redirect()->route('locations.index')
            ->with('success', 'Lokasi/Ruangan berhasil ditambahkan.');
    }

    public function edit(Location $location): View
    {
        return view('master.locations.edit', compact('location'));
    }

    public function update(StoreLocationRequest $request, Location $location): RedirectResponse
    {
        $location->update($request->validated());

        return redirect()->route('locations.index')
            ->with('success', 'Lokasi/Ruangan berhasil diperbarui.');
    }

    public function destroy(Location $location): RedirectResponse
    {
        if ($location->items()->exists() || $location->assetUnits()->exists()) {
            return redirect()->route('locations.index')
                ->with('error', 'Lokasi/Ruangan tidak dapat dihapus karena masih menampung item atau unit aset.');
        }

        $location->delete();

        return redirect()->route('locations.index')
            ->with('success', 'Lokasi/Ruangan berhasil dihapus.');
    }
}
