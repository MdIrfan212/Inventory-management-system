@extends('layouts.app')
@section('title', 'User Management')
@section('content')
<div class="page-head">
    <div>
        <h1>User Management</h1>
        <p>Create accounts and assign each user to a location</p>
    </div>
</div>

<div class="card">
    <h2>Create user</h2>
    <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf
        <div class="grid-2">
            <div class="field">
                <label for="name">Full name</label>
                <input id="name" name="name" value="{{ old('name') }}" required>
            </div>
            <div class="field">
                <label for="username">Username</label>
                <input id="username" name="username" value="{{ old('username') }}" autocomplete="off" required>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" autocomplete="new-password" minlength="6" required>
            </div>
            <div class="field">
                <label for="password_confirmation">Confirm password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" minlength="6" required>
            </div>
        </div>
        <div class="field" style="max-width:50%">
            <label for="location_id">Location</label>
            <select id="location_id" name="location_id" required>
                <option value="">Select a location...</option>
                @foreach ($locations as $location)
                    <option value="{{ $location->id }}" @selected(old('location_id') === $location->id)>{{ $location->name }} ({{ $location->category->label() }})</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-primary">+ Create user</button>
    </form>
</div>

<div class="card">
    <table>
        <thead><tr><th>Name</th><th>Username</th><th>Location</th><th>Status</th><th style="text-align:right">Actions</th></tr></thead>
        <tbody>
        @foreach ($users as $u)
            <tr>
                <td><strong>{{ $u->name }}</strong></td>
                <td><span class="code">{{ $u->username }}</span></td>
                <td>{{ $u->location->name }} <span class="badge badge-indigo">{{ $u->location->category->label() }}</span></td>
                <td><span class="badge {{ $u->is_active ? 'badge-green' : 'badge-red' }}">{{ $u->is_active ? 'Active' : 'Inactive' }}</span></td>
                <td>
                    <div class="actions">
                        @unless ($u->is(auth()->user()))
                            <form method="POST" action="{{ route('admin.users.toggle', $u) }}">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm {{ $u->is_active ? 'btn-warn' : 'btn-success' }}">{{ $u->is_active ? 'Deactivate' : 'Activate' }}</button>
                            </form>
                        @else
                            <span class="muted" style="font-size:12px">You</span>
                        @endunless
                    </div>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
