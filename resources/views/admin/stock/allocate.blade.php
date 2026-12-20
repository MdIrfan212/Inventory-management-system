@extends('layouts.app')
@section('title', 'Stock Allocation')
@section('content')
<div class="page-head">
    <div>
        <h1>Stock Allocation</h1>
        <p>Send new stock of a product to a department</p>
    </div>
    <a class="btn btn-light" href="{{ route('admin.stock.ledger') }}">View ledger</a>
</div>

<div class="card" style="max-width:640px">
    <form method="POST" action="{{ route('admin.stock.store') }}">
        @csrf
        <div class="field">
            <label for="product_id">Product</label>
            <select id="product_id" name="product_id" required>
                <option value="">Select a product...</option>
                @foreach ($products as $p)
                    <option value="{{ $p->id }}" @selected(old('product_id') === $p->id)>{{ $p->code }} — {{ $p->name }} ({{ $p->unit }})</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="location_id">Destination location</label>
            <select id="location_id" name="location_id" required>
                <option value="">Select a location...</option>
                @foreach ($locations as $l)
                    <option value="{{ $l->id }}" @selected(old('location_id') === $l->id)>{{ $l->name }} ({{ $l->category->label() }})</option>
                @endforeach
            </select>
        </div>
        <div class="field" style="max-width:200px">
            <label for="quantity">Quantity</label>
            <input id="quantity" type="number" name="quantity" min="1" value="{{ old('quantity') }}" required>
        </div>
        <button class="btn btn-primary">Allocate stock</button>
    </form>
</div>
@endsection
