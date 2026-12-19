@php
    $cartCount = session()->has('cart') ? array_sum(array_column(session('cart'), 'quantity')) : 0;
@endphp
<style>
    .hm-navbar {
        background: #ffffff;
        border-bottom: 1px solid #e6f4ea;
        position: sticky;
        top: 0;
        z-index: 1040;
        box-shadow: 0 2px 12px rgba(22, 163, 74, 0.04);
    }
    .hm-navbar-inner {
        max-width: 1320px;
        margin: 0 auto;
        padding: 10px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .hm-brand {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        color: #111827;
    }
    .hm-brand-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: linear-gradient(135deg, #16a34a, #22c55e);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        box-shadow: 0 4px 10px rgba(22, 163, 74, 0.25);
        flex-shrink: 0;
    }
    .hm-brand-text {
        font-family: 'Outfit', sans-serif;
        font-weight: 800;
        font-size: 1.25rem;
        letter-spacing: -0.02em;
        color: #0f172a;
        line-height: 1.1;
    }
    .hm-brand-sub {
        display: block;
        font-size: 0.68rem;
        font-weight: 600;
        color: #16a34a;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }
    .hm-nav-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .hm-pill-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 13px;
        border-radius: 999px;
        border: 1px solid #dcfce7;
        background: #f0fdf4;
        color: #15803d;
        font-family: 'Outfit', sans-serif;
        font-size: 0.82rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .hm-pill-btn:hover {
        background: #16a34a;
        color: #ffffff;
        border-color: #16a34a;
    }
    .hm-icon-btn {
        position: relative;
        width: 38px;
        height: 38px;
        border-radius: 999px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #1e293b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .hm-icon-btn:hover {
        border-color: #16a34a;
        color: #16a34a;
        background: #f0fdf4;
    }
    .hm-cart-badge {
        position: absolute;
        top: -5px;
        right: -5px;
        min-width: 19px;
        height: 19px;
        padding: 0 5px;
        border-radius: 999px;
        background: #16a34a;
        color: #ffffff;
        font-size: 0.68rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid #ffffff;
    }
    @media (max-width: 576px) {
        .hm-navbar-inner {
            padding: 8px 12px;
            gap: 8px;
        }
        .hm-brand {
            gap: 8px;
            min-width: 0;
        }
        .hm-brand-icon {
            width: 34px;
            height: 34px;
            border-radius: 9px;
        }
        .hm-brand-icon svg {
            width: 19px;
            height: 19px;
        }
        .hm-brand-text {
            font-size: 1.02rem;
            white-space: nowrap;
        }
        .hm-brand-sub {
            font-size: 0.6rem;
            white-space: nowrap;
        }
        .hm-nav-actions {
            gap: 6px;
            flex-shrink: 0;
        }
        .hm-pill-btn span {
            display: none;
        }
        .hm-pill-btn {
            width: 34px;
            height: 34px;
            padding: 0;
            justify-content: center;
            font-size: 0.95rem;
        }
        .hm-icon-btn {
            width: 34px;
            height: 34px;
            font-size: 0.95rem;
        }
        .hm-cart-badge {
            min-width: 17px;
            height: 17px;
            font-size: 0.62rem;
            top: -4px;
            right: -4px;
        }
    }
    @media (max-width: 360px) {
        .hm-brand-sub {
            display: none;
        }
        .hm-brand-text {
            font-size: 0.96rem;
        }
    }
</style>

<header class="hm-navbar">
    <div class="hm-navbar-inner">
        <a href="{{ route('home') }}" class="hm-brand">
            <span class="hm-brand-icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2C7 2 3 6 3 11c0 4.5 3.5 8.5 8 9v2h2v-2c4.5-.5 8-4.5 8-9 0-5-4-9-9-9z"/>
                    <path d="M8 11c1.5-2 3.5-3 4-3s2.5 1 4 3"/>
                </svg>
            </span>
            <span>
                <span class="hm-brand-text">Healthy Meal</span>
                <span class="hm-brand-sub">Fresh Gym Nutrition</span>
            </span>
        </a>

        <div class="hm-nav-actions">
            <a href="{{ route('shop', ['highlight' => 'special']) }}" class="hm-pill-btn" title="Chef's Special & Loyalty">
                <i class="bi bi-award"></i>
                <span>Loyalty</span>
            </a>

            <a href="{{ auth()->check() ? route('orders.index') : route('login') }}" class="hm-pill-btn" title="Track Order">
                <i class="bi bi-geo-alt"></i>
                <span>Track</span>
            </a>

            <a href="{{ route('shop') }}" class="hm-pill-btn d-none d-md-inline-flex" title="Full Menu">
                <i class="bi bi-grid"></i>
                <span>Menu</span>
            </a>

            @auth
                <div class="dropdown">
                    <button class="hm-icon-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Account" style="border-radius: 999px;">
                        <i class="bi bi-person-fill"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3 mt-2">
                        <li class="px-3 py-2 border-bottom">
                            <div class="fw-bold small text-dark">{{ auth()->user()->name }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">{{ auth()->user()->email }}</div>
                        </li>
                        @if(auth()->user()->is_admin)
                            <li><a class="dropdown-item py-2 text-success fw-semibold" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Admin Panel</a></li>
                        @endif
                        <li><a class="dropdown-item py-2" href="{{ route('dashboard') }}"><i class="bi bi-person-circle me-2"></i>Dashboard</a></li>
                        <li><a class="dropdown-item py-2" href="{{ route('orders.index') }}"><i class="bi bi-bag-check me-2"></i>My Orders</a></li>
                        <li><a class="dropdown-item py-2" href="{{ route('wishlist.index') }}"><i class="bi bi-heart me-2"></i>Saved Meals</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item py-2 text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            @else
                <a href="{{ route('login') }}" class="hm-icon-btn" title="Login / Register">
                    <i class="bi bi-person"></i>
                </a>
            @endauth

            <a href="{{ route('cart.index') }}" class="hm-icon-btn" title="View Cart">
                <i class="bi bi-cart3"></i>
                <span class="hm-cart-badge" id="hm-header-cart-badge" data-cart-badge style="{{ $cartCount > 0 ? 'display:flex;' : 'display:none;' }}">
                    {{ $cartCount }}
                </span>
            </a>
        </div>
    </div>
</header>
