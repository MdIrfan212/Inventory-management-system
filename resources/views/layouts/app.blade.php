<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Inventory System</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
@php($user = auth()->user())
<div class="app">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon">IS</div>
            <div>
                <strong>Inventory System</strong>
                <small>{{ $user->isAdministration() ? 'Administration console' : $user->location->name }}</small>
            </div>
        </div>
        <nav class="nav">
            @if ($user->isAdministration())
                <div class="nav-label">Master data</div>
                <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">Products Catalog</a>
                <a href="{{ route('admin.locations.index') }}" class="{{ request()->routeIs('admin.locations.*') ? 'active' : '' }}">Location Management</a>
                <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">User Management</a>
                <div class="nav-label">Inventory</div>
                <a href="{{ route('admin.stock.create') }}" class="{{ request()->routeIs('admin.stock.create') ? 'active' : '' }}">Stock Allocation</a>
                <a href="{{ route('admin.stock.ledger') }}" class="{{ request()->routeIs('admin.stock.ledger') ? 'active' : '' }}">Inventory Ledger</a>
            @else
                <div class="nav-label">My location</div>
                <a href="{{ route('inventory.index') }}" class="active">Stock on Hand</a>
            @endif
        </nav>
        <div class="user-box">
            <strong>{{ $user->name }}</strong>
            <small>{{ $user->location->name }} · {{ $user->location->category->label() }}</small>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Log out</button>
            </form>
        </div>
    </aside>

    <main class="main">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        @yield('content')
    </main>
</div>
</body>
</html>
