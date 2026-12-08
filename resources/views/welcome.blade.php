<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StayDesk - Hotel Management</title>
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark" style="background:#17263d">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/"><i class="fa-solid fa-bed me-2"></i>StayDesk</a>
            <div>
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('guest.dashboard') }}" class="btn btn-outline-light btn-sm">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-light btn-sm">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="text-center mb-5">
            <h1 class="display-5 fw-bold" style="color:#17263d">A complete front desk, in one place.</h1>
            <p class="lead text-muted mx-auto" style="max-width:680px">Manage rooms and reservations, serve guests, and keep payments organized from a focused hotel operations dashboard.</p>
            @guest
                <a href="{{ route('register') }}" class="btn btn-primary btn-lg mt-3">Create guest account</a>
                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg mt-3 ms-sm-2">Sign in</a>
            @endguest
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title" style="color:#17263d">Room Management</h5>
                        <p class="card-text text-muted">Add, edit, and track room availability and status.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title" style="color:#17263d">Reservations</h5>
                        <p class="card-text text-muted">Book rooms, check-in/out guests, manage bookings.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title" style="color:#17263d">Food & Payments</h5>
                        <p class="card-text text-muted">Order food, track orders, and process payments.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <h5 class="text-muted">Demo Credentials</h5>
            <form id="admin-login" method="POST" action="{{ route('login') }}" class="d-none">
                @csrf
                <input type="hidden" name="email" value="admin@gmail.com">
                <input type="hidden" name="password" value="password">
            </form>
            <form id="guest-login" method="POST" action="{{ route('login') }}" class="d-none">
                @csrf
                <input type="hidden" name="email" value="guest@gmail.com">
                <input type="hidden" name="password" value="password">
            </form>
            <p><button type="button" onclick="document.getElementById('admin-login').submit();" class="btn btn-outline-primary btn-sm">Login as Admin</button> <code>admin@gmail.com / password</code></p>
            <p><button type="button" onclick="document.getElementById('guest-login').submit();" class="btn btn-outline-success btn-sm">Login as Guest</button> <code>guest@gmail.com / password</code></p>
        </div>
    </div>
</body>
</html>
