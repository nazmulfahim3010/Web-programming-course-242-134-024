@php($u = auth()->user())
<nav class="navbar navbar-expand-lg navbar-kc sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}"><i class="bi bi-flower1 text-warning"></i> KrishiConnect</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                @guest
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('listings.*') ? 'active' : '' }}" href="{{ route('listings.index') }}">Browse Products</a></li>
                @endguest

                @auth
                    @if($u->isFarmer())
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('farmer.dashboard') ? 'active' : '' }}" href="{{ route('farmer.dashboard') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('farmer.listings.*') ? 'active' : '' }}" href="{{ route('farmer.listings.index') }}">My Listings</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('farmer.requests.*') ? 'active' : '' }}" href="{{ route('farmer.requests.index') }}">Requests</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('listings.*') ? 'active' : '' }}" href="{{ route('listings.index') }}">Browse</a></li>
                    @elseif($u->isBuyer())
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('buyer.dashboard') ? 'active' : '' }}" href="{{ route('buyer.dashboard') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('listings.*') ? 'active' : '' }}" href="{{ route('listings.index') }}">Browse Products</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('buyer.requests.*') ? 'active' : '' }}" href="{{ route('buyer.requests.index') }}">My Requests</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">Users</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">Categories</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.listings.*') ? 'active' : '' }}" href="{{ route('admin.listings.index') }}">Listings</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">Reports</a></li>
                    @endif
                @endauth
            </ul>

            <ul class="navbar-nav align-items-lg-center">
                @guest
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    <li class="nav-item"><a class="btn btn-amber btn-sm ms-lg-2" href="{{ route('register') }}">Register</a></li>
                @else
                    @php($unread = $u->unreadNotificationCount())
                    <li class="nav-item">
                        <a class="nav-link position-relative" href="{{ route('notifications.index') }}" aria-label="Notifications">
                            <i class="bi bi-bell-fill"></i>
                            @if($unread > 0)
                                <span class="badge rounded-pill bg-warning text-dark position-absolute top-0 start-100 translate-middle-x" style="font-size:.65rem">{{ $unread }}</span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i> {{ $u->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><span class="dropdown-item-text small text-muted text-capitalize">{{ $u->role }}</span></li>
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">@csrf
                                    <button class="dropdown-item" type="submit">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>
