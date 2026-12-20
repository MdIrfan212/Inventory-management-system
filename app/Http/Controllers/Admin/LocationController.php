<?php

namespace App\Http\Controllers\Admin;

use App\Enums\LocationCategory;
use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LocationController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search'));
        $category = $request->query('category');
        $status = $request->query('status', 'all');

        $locations = Location::query()
            ->withCount(['users', 'inventories'])
            ->when($search !== '', fn ($q) => $q->whereLike('name', "%{$search}%"))
            ->when($category, fn ($q) => $q->where('category', $category))
            ->when($status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($status === 'inactive', fn ($q) => $q->where('is_active', false))
            ->latest()
            ->get();

        return view('admin.locations.index', [
            'locations' => $locations,
            'categories' => LocationCategory::cases(),
            'search' => $search,
            'category' => $category,
            'status' => $status,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::enum(LocationCategory::class)],
        ]);

        Location::create(['name' => trim($data['name']), 'category' => $data['category'], 'is_active' => true]);

        return back()->with('success', 'Location created.');
    }

    public function deactivate(Location $location)
    {
        if ($location->isAdministration()) {
            return back()->with('error', 'The Administration Office cannot be deactivated.');
        }

        $location->update(['is_active' => false]);

        return back()->with('success', "{$location->name} deactivated.");
    }
}
