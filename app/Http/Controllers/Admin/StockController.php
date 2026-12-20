<?php

namespace App\Http\Controllers\Admin;

use App\Enums\LocationCategory;
use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\Location;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StockController extends Controller
{
    /** Stock Allocation: Administration sends new stock to a department. */
    public function create()
    {
        return view('admin.stock.allocate', [
            'products' => Product::where('is_active', true)->orderBy('name')->get(),
            'locations' => $this->operationalLocations(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', Rule::exists('products', 'id')->where('is_active', true)],
            'location_id' => ['required', Rule::exists('locations', 'id')
                ->where('is_active', true)
                ->whereNot('category', LocationCategory::ADMINISTRATION->value)],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
        ]);

        // Like the original, every allocation creates a new inventory record (a batch).
        $inventory = Inventory::create($data)->load('product', 'location');

        return redirect()->route('admin.stock.ledger')->with(
            'success',
            "Allocated {$inventory->quantity} {$inventory->product->unit} of {$inventory->product->name} to {$inventory->location->name}."
        );
    }

    /** Stock Ledger: every inventory record across all locations. */
    public function ledger(Request $request)
    {
        $locationId = $request->query('location');
        $search = trim((string) $request->query('search'));

        $items = Inventory::with(['product', 'location'])
            ->when($locationId, fn ($q) => $q->where('location_id', $locationId))
            ->when($search !== '', fn ($q) => $q->whereHas('product', fn ($p) => $p
                ->whereLike('name', "%{$search}%")->orWhereLike('code', "%{$search}%")))
            ->latest()
            ->get();

        return view('admin.stock.ledger', [
            'items' => $items,
            'locations' => $this->operationalLocations(),
            'locationId' => $locationId,
            'search' => $search,
            'totalUnits' => $items->sum('quantity'),
        ]);
    }

    private function operationalLocations()
    {
        return Location::where('is_active', true)
            ->where('category', '!=', LocationCategory::ADMINISTRATION->value)
            ->orderBy('name')
            ->get();
    }
}
