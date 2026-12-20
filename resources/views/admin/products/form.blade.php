@extends('layouts.app')
@section('title', $product->exists ? 'Edit Product' : 'Add Product')
@section('content')
<div class="page-head">
    <div>
        <h1>{{ $product->exists ? 'Edit Product' : 'Add New Product' }}</h1>
        <p>{{ $product->exists ? 'Update the details of '.$product->name : 'Register a new product in the global catalog' }}</p>
    </div>
    <a class="btn btn-light" href="{{ route('admin.products.index') }}">&larr; Back to catalog</a>
</div>

<div class="card" style="max-width:640px">
    <form method="POST" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
        @csrf
        @if ($product->exists) @method('PUT') @endif
        <div class="grid-2">
            <div class="field">
                <label for="code">Product code</label>
                <input id="code" name="code" value="{{ old('code', $product->code) }}" placeholder="MED-003" required>
                @error('code')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label for="unit">Unit</label>
                <input id="unit" name="unit" value="{{ old('unit', $product->unit) }}" placeholder="Box, Strip, Pair..." required>
                @error('unit')<div class="error-text">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="field">
            <label for="name">Product name</label>
            <input id="name" name="name" value="{{ old('name', $product->name) }}" placeholder="Paracetamol 500mg Tab" required>
            @error('name')<div class="error-text">{{ $message }}</div>@enderror
        </div>
        <div class="field">
            <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active))> Active</label>
        </div>
        <button class="btn btn-primary">{{ $product->exists ? 'Save changes' : 'Create product' }}</button>
    </form>
</div>
@endsection
