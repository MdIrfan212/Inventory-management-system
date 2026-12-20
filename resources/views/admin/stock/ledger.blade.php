@extends('layouts.app')
@section('title', 'Inventory Ledger')
@section('content')
<div class="page-head">
    <div>
        <h1>Inventory Ledger</h1>
        <p>Stock records across every location</p>
    </div>
    <a class="btn btn-primary" href="{{ route('admin.stock.create') }}">+ Allocate stock</a>
</div>

<div class="stats">
    <div class="stat"><small>Stock records</small><strong>{{ $items->count() }}</strong></div>
    <div class="stat"><small>Total units on hand</small><strong>{{ number_format($totalUnits) }}</strong></div>
    <div class="stat"><small>Out of stock</small><strong>{{ $items->where('quantity', 0)->count() }}</strong></div>
</div>

<div class="card">
    <form class="toolbar" method="GET">
        <input type="search" name="search" value="{{ $search }}" placeholder="Search product name or code...">
        <select name="location" onchange="this.form.submit()">
            <option value="">All locations</option>
            @foreach ($locations as $l)
                <option value="{{ $l->id }}" @selected($locationId === $l->id)>{{ $l->name }}</option>
            @endforeach
        </select>
        <button class="btn btn-light">Filter</button>
    </form>
    <table>
        <thead><tr><th>Product</th><th>Location</th><th>Quantity</th><th>Allocated</th><th>Last updated</th></tr></thead>
        <tbody>
        @forelse ($items as $item)
            <tr>
                <td><span class="code">{{ $item->product->code }}</span> <strong>{{ $item->product->name }}</strong></td>
                <td>{{ $item->location->name }} <span class="badge badge-indigo">{{ $item->location->category->label() }}</span></td>
                <td>
                    <strong>{{ $item->quantity }}</strong> <span class="muted">{{ $item->product->unit }}</span>
                    @if ($item->quantity === 0) <span class="badge badge-red">Empty</span>
                    @elseif ($item->quantity < 10) <span class="badge badge-amber">Low</span> @endif
                </td>
                <td class="muted">{{ $item->created_at->format('d M Y, H:i') }}</td>
                <td class="muted">{{ $item->updated_at->diffForHumans() }}</td>
            </tr>
        @empty
            <tr><td colspan="5" class="empty">No stock has been allocated yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
