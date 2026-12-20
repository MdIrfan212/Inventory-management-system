@extends('layouts.app')
@section('title', 'Stock on Hand')
@section('content')
<div class="page-head">
    <div>
        <h1>{{ $location->name }}</h1>
        <p>Stock held at your location. Distribute it to patients or trash expired/damaged units.</p>
    </div>
</div>

<div class="stats">
    <div class="stat"><small>Stock records</small><strong>{{ $items->count() }}</strong></div>
    <div class="stat"><small>Total units on hand</small><strong>{{ number_format($items->sum('quantity')) }}</strong></div>
    <div class="stat"><small>Low or empty</small><strong>{{ $items->where('quantity', '<', 10)->count() }}</strong></div>
</div>

<div class="card">
    <form class="toolbar" method="GET">
        <input type="search" name="search" value="{{ $search }}" placeholder="Search product name or code...">
        <button class="btn btn-light">Search</button>
    </form>
    <table>
        <thead><tr><th>Product</th><th>Available</th><th>Received</th><th style="text-align:right">Reduce stock</th></tr></thead>
        <tbody>
        @forelse ($items as $item)
            <tr>
                <td><span class="code">{{ $item->product->code }}</span> <strong>{{ $item->product->name }}</strong></td>
                <td>
                    <strong>{{ $item->quantity }}</strong> <span class="muted">{{ $item->product->unit }}</span>
                    @if ($item->quantity === 0) <span class="badge badge-red">Empty</span>
                    @elseif ($item->quantity < 10) <span class="badge badge-amber">Low</span> @endif
                </td>
                <td class="muted">{{ $item->created_at->format('d M Y') }}</td>
                <td>
                    @if ($item->quantity > 0)
                        <form method="POST" class="qty-form" action="{{ route('inventory.distribute', $item->id) }}">
                            @csrf
                            <input type="number" name="quantity" min="1" max="{{ $item->quantity }}" value="1" required aria-label="Quantity">
                            <button class="btn btn-primary btn-sm">Distribute</button>
                            <button class="btn btn-danger btn-sm" formaction="{{ route('inventory.trash', $item->id) }}"
                                    onclick="return confirm('Trash these units? Trashed stock is removed from your count.')">Trash</button>
                        </form>
                    @else
                        <div class="actions muted" style="font-size:12px">No stock left</div>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="empty">No stock has been allocated to your location yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
