@extends('layouts.app')
@section('title', 'Product Catalog')
@section('content')
<div class="page-head">
    <div>
        <h1>Global Product Catalog</h1>
        <p>Manage and view all registered system products</p>
    </div>
    <a class="btn btn-primary" href="{{ route('admin.products.create') }}">+ Add New Product</a>
</div>

<div class="card">
    <form class="toolbar" method="GET">
        <input type="search" name="search" value="{{ $search }}" placeholder="Search by name or code...">
        <select name="status" onchange="this.form.submit()">
            <option value="all" @selected($status === 'all')>All statuses</option>
            <option value="active" @selected($status === 'active')>Active</option>
            <option value="inactive" @selected($status === 'inactive')>Inactive</option>
        </select>
        <button class="btn btn-light">Filter</button>
    </form>

    <table>
        <thead><tr><th>Code</th><th>Name</th><th>Unit</th><th>Status</th><th style="text-align:right">Actions</th></tr></thead>
        <tbody>
        @forelse ($products as $product)
            <tr>
                <td><span class="code">{{ $product->code }}</span></td>
                <td><strong>{{ $product->name }}</strong></td>
                <td class="muted">{{ $product->unit }}</td>
                <td>
                    <span class="badge {{ $product->is_active ? 'badge-green' : 'badge-red' }}">{{ $product->is_active ? 'Active' : 'Inactive' }}</span>
                </td>
                <td>
                    <div class="actions">
                        <a class="btn btn-light btn-sm" href="{{ route('admin.products.edit', $product) }}">Edit</a>
                        <form method="POST" action="{{ route('admin.products.toggle', $product) }}">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm {{ $product->is_active ? 'btn-warn' : 'btn-success' }}">{{ $product->is_active ? 'Deactivate' : 'Activate' }}</button>
                        </form>
                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Delete {{ $product->name }} and all of its stock records? This cannot be undone.')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="empty">No products found.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="table-foot">Showing {{ $products->count() }} {{ Str::plural('product', $products->count()) }}</div>
</div>
@endsection
