@extends('layouts.app')
@section('title', 'Location Management')
@section('content')
<div class="page-head">
    <div>
        <h1>Location Management</h1>
        <p>Departments that hold stock, and the Administration Office</p>
    </div>
</div>

<div class="card">
    <h2>Add location</h2>
    <form method="POST" action="{{ route('admin.locations.store') }}" class="grid-3">
        @csrf
        <div>
            <label for="name">Name</label>
            <input id="name" name="name" value="{{ old('name') }}" placeholder="e.g. Emergency Ward" required>
        </div>
        <div>
            <label for="category">Category</label>
            <select id="category" name="category" required>
                @foreach ($categories as $c)
                    <option value="{{ $c->value }}" @selected(old('category') === $c->value)>{{ $c->label() }}</option>
                @endforeach
            </select>
        </div>
        <div><button class="btn btn-primary">+ Create location</button></div>
    </form>
</div>

<div class="card">
    <form class="toolbar" method="GET">
        <input type="search" name="search" value="{{ $search }}" placeholder="Search by name...">
        <select name="category" onchange="this.form.submit()">
            <option value="">All categories</option>
            @foreach ($categories as $c)
                <option value="{{ $c->value }}" @selected($category === $c->value)>{{ $c->label() }}</option>
            @endforeach
        </select>
        <select name="status" onchange="this.form.submit()">
            <option value="all" @selected($status === 'all')>All statuses</option>
            <option value="active" @selected($status === 'active')>Active</option>
            <option value="inactive" @selected($status === 'inactive')>Inactive</option>
        </select>
        <button class="btn btn-light">Filter</button>
    </form>

    <table>
        <thead><tr><th>Name</th><th>Category</th><th>Users</th><th>Stock records</th><th>Status</th><th style="text-align:right">Actions</th></tr></thead>
        <tbody>
        @forelse ($locations as $location)
            <tr>
                <td><strong>{{ $location->name }}</strong></td>
                <td><span class="badge badge-indigo">{{ $location->category->label() }}</span></td>
                <td>{{ $location->users_count }}</td>
                <td>{{ $location->inventories_count }}</td>
                <td><span class="badge {{ $location->is_active ? 'badge-green' : 'badge-red' }}">{{ $location->is_active ? 'Active' : 'Inactive' }}</span></td>
                <td>
                    <div class="actions">
                        @if ($location->is_active && ! $location->isAdministration())
                            <form method="POST" action="{{ route('admin.locations.deactivate', $location) }}" onsubmit="return confirm('Deactivate {{ $location->name }}? Its users will no longer be able to sign in.')">
                                @csrf @method('PATCH')
                                <button class="btn btn-warn btn-sm">Deactivate</button>
                            </form>
                        @elseif ($location->isAdministration())
                            <span class="muted" style="font-size:12px">Protected</span>
                        @endif
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="empty">No locations found.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
