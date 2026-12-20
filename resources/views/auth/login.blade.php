<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in · Inventory System</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="login">
    <section class="login-hero">
        <div class="brand" style="border:0;padding:0">
            <div class="brand-icon">IS</div>
            <div><strong>Inventory System</strong><small>Healthcare stock control</small></div>
        </div>
        <div>
            <h2>Every unit tracked, from the store to the ward.</h2>
            <ul>
                <li>Each user only sees the data for their own location</li>
                <li>Live stock levels for every location</li>
                <li>Distribute or trash stock in a couple of clicks</li>
            </ul>
        </div>
        <small>&copy; {{ date('Y') }} Inventory Management System</small>
    </section>

    <section class="login-form">
        <div class="box">
            <h1>Welcome back</h1>
            <p class="muted">Sign in with the credentials provided by your administrator.</p>

            @if ($errors->any())
                <div class="alert alert-error">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ url('/login') }}">
                @csrf
                <div class="field">
                    <label for="username">Username</label>
                    <input id="username" name="username" value="{{ old('username') }}" placeholder="e.g. admin" autocomplete="username" required autofocus>
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" placeholder="••••••••" autocomplete="current-password" required>
                </div>
                <label class="check"><input type="checkbox" name="remember"> Keep me signed in</label>
                <button class="btn btn-primary" type="submit">Sign In</button>
            </form>

            @if (app()->isLocal())
                <div class="test-accounts">
                    Test accounts (development only)
                    <div class="chips">
                        @foreach (['admin' => 'Admin', 'store_user' => 'Store', 'lab_user' => 'Lab', 'ward_user' => 'Ward', 'pharmacy_user' => 'Pharmacy'] as $u => $label)
                            <button type="button" onclick="document.getElementById('username').value='{{ $u }}';document.getElementById('password').focus()">{{ $label }}</button>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
</div>
</body>
</html>
