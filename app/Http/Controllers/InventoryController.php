<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Operational departments: see and reduce the stock held at their own location. */
class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search'));

        $items = Inventory::with('product')
            ->where('location_id', $request->user()->location_id)
            ->when($search !== '', fn ($q) => $q->whereHas('product', fn ($p) => $p
                ->whereLike('name', "%{$search}%")->orWhereLike('code', "%{$search}%")))
            ->latest()
            ->get();

        return view('inventory.index', [
            'items' => $items,
            'search' => $search,
            'location' => $request->user()->location,
        ]);
    }

    public function distribute(Request $request, string $inventory)
    {
        return $this->reduce($request, $inventory, 'distributed');
    }

    public function trash(Request $request, string $inventory)
    {
        return $this->reduce($request, $inventory, 'trashed');
    }

    private function reduce(Request $request, string $inventoryId, string $action)
    {
        $quantity = (int) $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ])['quantity'];

        $item = DB::transaction(function () use ($request, $inventoryId, $quantity) {
            // Lock the row so two requests can't both spend the same stock.
            $item = Inventory::with('product')->lockForUpdate()->find($inventoryId);

            if (! $item || $item->location_id !== $request->user()->location_id) {
                abort(404, 'Inventory item not found at your assigned location.');
            }

            if ($item->quantity < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => "Requested quantity exceeds available stock ({$item->quantity}).",
                ]);
            }

            $item->decrement('quantity', $quantity);

            return $item;
        });

        return back()->with('success', "{$quantity} {$item->product->unit} of {$item->product->name} {$action}.");
    }
}
