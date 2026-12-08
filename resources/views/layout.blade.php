<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#17263d">
    <title>@yield('title', 'Hotel Management') - StayDesk</title>
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to main content</a>
    @php($user = auth()->user())
    <aside class="sidebar d-none d-lg-flex" aria-label="Primary navigation">
        <a class="brand" href="{{ $user->isAdmin() ? route('admin.dashboard') : route('guest.dashboard') }}">
            <span class="brand-mark"><i class="fa-solid fa-bed" aria-hidden="true"></i></span>
            <span><strong>StayDesk</strong><small>Hotel Management</small></span>
        </a>
        <nav class="sidebar-nav">
            @if ($user->isAdmin())
                <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-chart-pie"></i><span>Dashboard</span></a>
                <a class="{{ request()->routeIs('admin.rooms.*') ? 'active' : '' }}" href="{{ route('admin.rooms.index') }}"><i class="fa-solid fa-bed"></i><span>Rooms</span></a>
                <a class="{{ request()->routeIs('admin.reservations.*') ? 'active' : '' }}" href="{{ route('admin.reservations.index') }}"><i class="fa-solid fa-calendar-check"></i><span>Reservations</span></a>
                <a class="{{ request()->routeIs('admin.guests.*') ? 'active' : '' }}" href="{{ route('admin.guests.index') }}"><i class="fa-solid fa-users"></i><span>Guests</span></a>
                <a class="{{ request()->routeIs('admin.foods.*') ? 'active' : '' }}" href="{{ route('admin.foods.index') }}"><i class="fa-solid fa-utensils"></i><span>Food Menu</span></a>
                <a class="{{ request()->routeIs('admin.food-orders.*') ? 'active' : '' }}" href="{{ route('admin.food-orders.index') }}"><i class="fa-solid fa-bell-concierge"></i><span>Food Orders</span></a>
                <a class="{{ request()->routeIs('admin.payments.*') ? 'active' : '' }}" href="{{ route('admin.payments.index') }}"><i class="fa-solid fa-credit-card"></i><span>Payments</span></a>
                <a class="{{ request()->routeIs('admin.algorithms.*') ? 'active' : '' }}" href="{{ route('admin.algorithms.index') }}"><i class="fa-solid fa-code-branch"></i><span>Algorithms</span></a>
            @else
                <a class="{{ request()->routeIs('guest.dashboard') ? 'active' : '' }}" href="{{ route('guest.dashboard') }}"><i class="fa-solid fa-calendar-check"></i><span>My Bookings</span></a>
                <a class="{{ request()->routeIs('guest.rooms') ? 'active' : '' }}" href="{{ route('guest.rooms') }}"><i class="fa-solid fa-door-open"></i><span>Browse Rooms</span></a>
                <a class="{{ request()->routeIs('guest.menu') ? 'active' : '' }}" href="{{ route('guest.menu') }}"><i class="fa-solid fa-utensils"></i><span>Food Menu</span></a>
            @endif
        </nav>
        <div class="sidebar-footer">
            <a class="{{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.show') }}"><i class="fa-solid fa-user"></i><span>{{ $user->name }}</span></a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"><i class="fa-solid fa-arrow-right-from-bracket"></i><span>Log out</span></button>
            </form>
        </div>
    </aside>

    <header class="mobile-header d-lg-none">
        <button class="btn btn-link" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNavigation" aria-controls="mobileNavigation" aria-label="Open navigation">
            <i class="fa-solid fa-bars"></i>
        </button>
        <a class="brand-mobile" href="{{ $user->isAdmin() ? route('admin.dashboard') : route('guest.dashboard') }}">StayDesk</a>
    </header>
    <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileNavigation" aria-labelledby="mobileNavigationLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="mobileNavigationLabel">StayDesk</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-0">
            <nav class="sidebar-nav p-3">
                @if ($user->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fa-solid fa-chart-pie"></i><span>Dashboard</span></a>
                    <a href="{{ route('admin.rooms.index') }}" class="{{ request()->routeIs('admin.rooms.*') ? 'active' : '' }}"><i class="fa-solid fa-bed"></i><span>Rooms</span></a>
                    <a href="{{ route('admin.reservations.index') }}" class="{{ request()->routeIs('admin.reservations.*') ? 'active' : '' }}"><i class="fa-solid fa-calendar-check"></i><span>Reservations</span></a>
                    <a href="{{ route('admin.guests.index') }}" class="{{ request()->routeIs('admin.guests.*') ? 'active' : '' }}"><i class="fa-solid fa-users"></i><span>Guests</span></a>
                    <a href="{{ route('admin.foods.index') }}" class="{{ request()->routeIs('admin.foods.*') ? 'active' : '' }}"><i class="fa-solid fa-utensils"></i><span>Food Menu</span></a>
                    <a href="{{ route('admin.food-orders.index') }}" class="{{ request()->routeIs('admin.food-orders.*') ? 'active' : '' }}"><i class="fa-solid fa-bell-concierge"></i><span>Food Orders</span></a>
                    <a href="{{ route('admin.payments.index') }}" class="{{ request()->routeIs('admin.payments.*') ? 'active' : '' }}"><i class="fa-solid fa-credit-card"></i><span>Payments</span></a>
                    <a href="{{ route('admin.algorithms.index') }}" class="{{ request()->routeIs('admin.algorithms.*') ? 'active' : '' }}"><i class="fa-solid fa-code-branch"></i><span>Algorithms</span></a>
                @else
                    <a href="{{ route('guest.dashboard') }}" class="{{ request()->routeIs('guest.dashboard') ? 'active' : '' }}"><i class="fa-solid fa-calendar-check"></i><span>My Bookings</span></a>
                    <a href="{{ route('guest.rooms') }}" class="{{ request()->routeIs('guest.rooms') ? 'active' : '' }}"><i class="fa-solid fa-door-open"></i><span>Browse Rooms</span></a>
                    <a href="{{ route('guest.menu') }}" class="{{ request()->routeIs('guest.menu') ? 'active' : '' }}"><i class="fa-solid fa-utensils"></i><span>Food Menu</span></a>
                @endif
                <a href="{{ route('profile.show') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}"><i class="fa-solid fa-user"></i><span>Profile</span></a>
            </nav>
        </div>
    </div>

    <main id="main-content" class="app-main">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="status">
                <i class="fa-solid fa-circle-check me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Dismiss"></button>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Dismiss"></button>
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>
